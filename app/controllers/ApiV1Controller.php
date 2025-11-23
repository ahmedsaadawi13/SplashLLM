<?php
// FILE: /app/controllers/ApiV1Controller.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/TenantApiKey.php';
require_once __DIR__ . '/../models/Assistant.php';
require_once __DIR__ . '/../models/Conversation.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/KnowledgeChunk.php';
require_once __DIR__ . '/../helpers/LlmRouterHelper.php';
require_once __DIR__ . '/../helpers/UsageHelper.php';

class ApiV1Controller extends Controller {

    private $apiKey;
    private $tenantId;

    public function __construct() {
        parent::__construct();
        $this->authenticateApiKey();
    }

    private function authenticateApiKey() {
        $apiKey = Request::header('X-API-KEY');

        if (empty($apiKey)) {
            Response::error('API key is required', 401);
            exit;
        }

        $apiKeyModel = new TenantApiKey();
        $keyData = $apiKeyModel->getWithTenant($apiKey);

        if (!$keyData) {
            Response::error('Invalid API key', 401);
            exit;
        }

        if ($keyData['tenant_status'] !== 'active') {
            Response::error('Tenant account is not active', 403);
            exit;
        }

        $this->apiKey = $keyData;
        $this->tenantId = $keyData['tenant_id'];

        $this->checkRateLimit();
    }

    private function checkRateLimit() {
        return true;
    }

    public function chat() {
        $data = Request::json();

        if (!isset($data['assistant_slug'])) {
            Response::error('assistant_slug is required');
            return;
        }

        if (!isset($data['messages']) || !is_array($data['messages'])) {
            Response::error('messages array is required');
            return;
        }

        $assistantSlug = $data['assistant_slug'];
        $messages = $data['messages'];
        $metadata = $data['metadata'] ?? [];

        $quotaCheck = UsageHelper::checkQuota($this->tenantId);
        if (!$quotaCheck['allowed']) {
            Response::error($quotaCheck['reason'], 429);
            return;
        }

        $assistantModel = new Assistant();
        $assistant = $assistantModel->getBySlug($assistantSlug, $this->tenantId);

        if (!$assistant) {
            Response::error('Assistant not found', 404);
            return;
        }

        if ($assistant['status'] !== 'active') {
            Response::error('Assistant is not active', 400);
            return;
        }

        $conversationModel = new Conversation();
        $conversationId = $conversationModel->createConversation([
            'tenant_id' => $this->tenantId,
            'assistant_id' => $assistant['id'],
            'started_by_user_id' => null,
            'external_user_id' => $metadata['external_user_id'] ?? null,
            'title' => isset($messages[0]['content']) ? substr($messages[0]['content'], 0, 100) : 'API Conversation',
            'status' => 'active'
        ]);

        $messageModel = new Message();
        foreach ($messages as $msg) {
            $messageModel->createMessage([
                'tenant_id' => $this->tenantId,
                'conversation_id' => $conversationId,
                'sender_type' => $msg['role'] === 'user' ? 'user' : 'assistant',
                'sender_user_id' => null,
                'role' => $msg['role'],
                'content' => $msg['content'],
                'metadata_json' => null
            ]);
        }

        $result = LlmRouterHelper::routeToProvider($assistant, $messages, $this->tenantId);

        if ($result['success']) {
            $assistantReply = $result['content'];

            $messageModel->createMessage([
                'tenant_id' => $this->tenantId,
                'conversation_id' => $conversationId,
                'sender_type' => 'assistant',
                'sender_user_id' => null,
                'role' => 'assistant',
                'content' => $assistantReply,
                'metadata_json' => null
            ]);

            $modelId = $result['model']['id'] ?? null;

            UsageHelper::trackConversation(
                $this->tenantId,
                $conversationId,
                $assistant['id'],
                $modelId,
                $result['request'],
                $result['response'],
                'success'
            );

            Response::success([
                'assistant_reply' => $assistantReply,
                'conversation_id' => $conversationId
            ], 'Success');
        } else {
            UsageHelper::logToFile('API Chat error: ' . ($result['error'] ?? 'unknown'), 'api.log');

            Response::error($result['error'] ?? 'Failed to get response from LLM');
        }
    }

    public function knowledgeQuery() {
        $data = Request::json();

        if (!isset($data['query'])) {
            Response::error('query is required');
            return;
        }

        $query = $data['query'];
        $limit = $data['limit'] ?? 5;

        $knowledgeChunkModel = new KnowledgeChunk();
        $chunks = $knowledgeChunkModel->searchByKeyword($this->tenantId, $query, $limit);

        Response::success([
            'results' => $chunks,
            'count' => count($chunks)
        ]);
    }

    public function usage() {
        $usage = UsageHelper::getCurrentUsage($this->tenantId);

        Response::success([
            'month' => date('Y-m'),
            'requests_count' => $usage['requests_count'] ?? 0,
            'estimated_tokens_input' => $usage['estimated_tokens_input'] ?? 0,
            'estimated_tokens_output' => $usage['estimated_tokens_output'] ?? 0,
            'total_tokens' => ($usage['estimated_tokens_input'] ?? 0) + ($usage['estimated_tokens_output'] ?? 0)
        ]);
    }
}
