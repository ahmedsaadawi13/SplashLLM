<?php
// FILE: /app/controllers/ChatController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Assistant.php';
require_once __DIR__ . '/../models/Conversation.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../helpers/LlmRouterHelper.php';
require_once __DIR__ . '/../helpers/UsageHelper.php';

class ChatController extends Controller {

    public function interface($slug) {
        $assistantModel = new Assistant();

        $tenantId = 1;
        if (Auth::check()) {
            $tenantId = Auth::tenantId();
        }

        $assistant = $assistantModel->getBySlug($slug, $tenantId);

        if (!$assistant) {
            http_response_code(404);
            echo '404 - Assistant not found';
            return;
        }

        if ($assistant['status'] !== 'active') {
            http_response_code(404);
            echo 'Assistant is not available';
            return;
        }

        if ($assistant['visibility'] === 'private' && !Auth::check()) {
            $this->redirect('/auth/login');
            return;
        }

        $this->view('chat/interface', ['assistant' => $assistant], null);
    }

    public function send($slug) {
        $assistantModel = new Assistant();

        $tenantId = 1;
        $userId = null;

        if (Auth::check()) {
            $tenantId = Auth::tenantId();
            $userId = Auth::id();
        }

        $assistant = $assistantModel->getBySlug($slug, $tenantId);

        if (!$assistant || $assistant['status'] !== 'active') {
            Response::error('Assistant not available', 404);
            return;
        }

        $data = Request::json();
        $userMessage = $data['message'] ?? '';
        $conversationId = $data['conversation_id'] ?? null;

        if (empty($userMessage)) {
            Response::error('Message is required');
            return;
        }

        $quotaCheck = UsageHelper::checkQuota($tenantId);
        if (!$quotaCheck['allowed']) {
            Response::error($quotaCheck['reason'], 429);
            return;
        }

        $conversationModel = new Conversation();
        $messageModel = new Message();

        if (!$conversationId) {
            $conversationId = $conversationModel->createConversation([
                'tenant_id' => $tenantId,
                'assistant_id' => $assistant['id'],
                'started_by_user_id' => $userId,
                'external_user_id' => null,
                'title' => substr($userMessage, 0, 100),
                'status' => 'active'
            ]);
        }

        $messageModel->createMessage([
            'tenant_id' => $tenantId,
            'conversation_id' => $conversationId,
            'sender_type' => 'user',
            'sender_user_id' => $userId,
            'role' => 'user',
            'content' => $userMessage,
            'metadata_json' => null
        ]);

        $conversationMessages = $messageModel->getRecentByConversation($conversationId, $tenantId, 10);

        $apiMessages = [];
        foreach ($conversationMessages as $msg) {
            $apiMessages[] = [
                'role' => $msg['role'],
                'content' => $msg['content']
            ];
        }

        $result = LlmRouterHelper::routeToProvider($assistant, $apiMessages, $tenantId);

        if ($result['success']) {
            $assistantReply = $result['content'];

            $messageModel->createMessage([
                'tenant_id' => $tenantId,
                'conversation_id' => $conversationId,
                'sender_type' => 'assistant',
                'sender_user_id' => null,
                'role' => 'assistant',
                'content' => $assistantReply,
                'metadata_json' => null
            ]);

            $modelId = $result['model']['id'] ?? null;

            UsageHelper::trackConversation(
                $tenantId,
                $conversationId,
                $assistant['id'],
                $modelId,
                $result['request'],
                $result['response'],
                'success'
            );

            Response::success([
                'reply' => $assistantReply,
                'conversation_id' => $conversationId
            ]);
        } else {
            UsageHelper::logToFile('Chat error: ' . $result['error'], 'llm_error.log');

            Response::error($result['error'] ?? 'Failed to get response');
        }
    }
}
