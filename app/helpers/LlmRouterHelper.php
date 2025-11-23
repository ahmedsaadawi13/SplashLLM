<?php
// FILE: /app/helpers/LlmRouterHelper.php

class LlmRouterHelper {

    public static function routeToProvider($assistant, $messages, $tenantId) {
        require_once __DIR__ . '/../models/LlmModel.php';
        require_once __DIR__ . '/../models/LlmProvider.php';
        require_once __DIR__ . '/../models/KnowledgeChunk.php';

        $llmModelModel = new LlmModel();
        $model = $llmModelModel->find($assistant['default_model_id']);

        if (!$model) {
            return [
                'success' => false,
                'error' => 'Model not found'
            ];
        }

        $llmProviderModel = new LlmProvider();
        $provider = $llmProviderModel->find($model['provider_id']);

        if (!$provider || !$provider['is_active']) {
            return [
                'success' => false,
                'error' => 'Provider not active'
            ];
        }

        $knowledgeContext = self::retrieveContextForAssistant($assistant['id'], $tenantId, $messages);

        $systemMessage = $assistant['system_prompt'];
        if (!empty($knowledgeContext)) {
            $systemMessage .= "\n\nRelevant context from knowledge base:\n" . $knowledgeContext;
        }

        $fullMessages = [
            ['role' => 'system', 'content' => $systemMessage]
        ];

        foreach ($messages as $msg) {
            $fullMessages[] = [
                'role' => $msg['role'],
                'content' => $msg['content']
            ];
        }

        $options = [
            'temperature' => $assistant['temperature'] ?? 0.7,
            'max_tokens' => $assistant['max_tokens'] ?? 1000,
            'top_p' => $assistant['top_p'] ?? 1.0
        ];

        $useSimulation = getenv('SIMULATE_LLM') === 'true' || !function_exists('curl_init');

        if ($useSimulation) {
            $result = ApiClientHelper::simulateLlmResponse($fullMessages, $assistant['name']);
        } else {
            $result = ApiClientHelper::callLlmProvider($provider, $model, $fullMessages, $options);
        }

        $result['model'] = $model;
        $result['provider'] = $provider;

        return $result;
    }

    public static function retrieveContextForAssistant($assistantId, $tenantId, $messages) {
        require_once __DIR__ . '/../models/KnowledgeChunk.php';

        $lastUserMessage = '';
        foreach (array_reverse($messages) as $msg) {
            if ($msg['role'] === 'user') {
                $lastUserMessage = $msg['content'];
                break;
            }
        }

        if (empty($lastUserMessage)) {
            return '';
        }

        $knowledgeChunkModel = new KnowledgeChunk();
        $chunks = $knowledgeChunkModel->searchForAssistant($assistantId, $tenantId, $lastUserMessage, 3);

        if (empty($chunks)) {
            return '';
        }

        $context = '';
        foreach ($chunks as $chunk) {
            $context .= $chunk['content_text'] . "\n\n";
        }

        return trim($context);
    }

    public static function estimateTokens($text) {
        return UsageHelper::estimateTokens($text);
    }
}
