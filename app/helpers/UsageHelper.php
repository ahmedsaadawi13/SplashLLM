<?php
// FILE: /app/helpers/UsageHelper.php

class UsageHelper {

    public static function estimateTokens($text) {
        $wordCount = str_word_count($text);
        return (int)ceil($wordCount * 1.3);
    }

    public static function trackConversation($tenantId, $conversationId, $assistantId, $modelId, $requestPayload, $responsePayload, $status = 'success', $errorMessage = null) {
        require_once __DIR__ . '/../models/LlmCall.php';

        $estimatedInputTokens = 0;
        $estimatedOutputTokens = 0;

        if (isset($responsePayload['usage'])) {
            $estimatedInputTokens = $responsePayload['usage']['prompt_tokens'] ?? 0;
            $estimatedOutputTokens = $responsePayload['usage']['completion_tokens'] ?? 0;
        } else {
            foreach ($requestPayload['messages'] ?? [] as $msg) {
                $estimatedInputTokens += self::estimateTokens($msg['content'] ?? '');
            }

            if (isset($responsePayload['choices'][0]['message']['content'])) {
                $estimatedOutputTokens = self::estimateTokens($responsePayload['choices'][0]['message']['content']);
            }
        }

        $llmCallModel = new LlmCall();
        $callId = $llmCallModel->create([
            'tenant_id' => $tenantId,
            'conversation_id' => $conversationId,
            'assistant_id' => $assistantId,
            'model_id' => $modelId,
            'request_payload_json' => json_encode($requestPayload),
            'response_payload_json' => json_encode($responsePayload),
            'estimated_input_tokens' => $estimatedInputTokens,
            'estimated_output_tokens' => $estimatedOutputTokens,
            'status' => $status,
            'error_message' => $errorMessage,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        self::updateTenantUsage($tenantId, $estimatedInputTokens, $estimatedOutputTokens);

        return $callId;
    }

    public static function updateTenantUsage($tenantId, $inputTokens, $outputTokens) {
        require_once __DIR__ . '/../models/TenantUsage.php';

        $currentMonth = date('Y-m');

        $tenantUsageModel = new TenantUsage();
        $usage = $tenantUsageModel->getByTenantAndMonth($tenantId, $currentMonth);

        if ($usage) {
            $tenantUsageModel->increment($tenantId, $currentMonth, [
                'requests_count' => 1,
                'estimated_tokens_input' => $inputTokens,
                'estimated_tokens_output' => $outputTokens,
                'api_calls_count' => 1
            ]);
        } else {
            $tenantUsageModel->create([
                'tenant_id' => $tenantId,
                'month' => $currentMonth,
                'requests_count' => 1,
                'estimated_tokens_input' => $inputTokens,
                'estimated_tokens_output' => $outputTokens,
                'api_calls_count' => 1,
                'assistants_count' => 0,
                'users_count' => 0,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    public static function checkQuota($tenantId) {
        require_once __DIR__ . '/../models/TenantSubscription.php';
        require_once __DIR__ . '/../models/TenantUsage.php';
        require_once __DIR__ . '/../models/Plan.php';

        $subscriptionModel = new TenantSubscription();
        $subscription = $subscriptionModel->getActiveByTenant($tenantId);

        if (!$subscription || $subscription['status'] !== 'active') {
            return [
                'allowed' => false,
                'reason' => 'No active subscription'
            ];
        }

        $planModel = new Plan();
        $plan = $planModel->find($subscription['plan_id']);

        if (!$plan) {
            return [
                'allowed' => false,
                'reason' => 'Invalid plan'
            ];
        }

        $currentMonth = date('Y-m');
        $tenantUsageModel = new TenantUsage();
        $usage = $tenantUsageModel->getByTenantAndMonth($tenantId, $currentMonth);

        if (!$usage) {
            return ['allowed' => true];
        }

        if ($plan['max_requests_per_month'] > 0 && $usage['requests_count'] >= $plan['max_requests_per_month']) {
            return [
                'allowed' => false,
                'reason' => 'Monthly request limit exceeded'
            ];
        }

        $totalTokens = $usage['estimated_tokens_input'] + $usage['estimated_tokens_output'];
        if ($plan['max_estimated_tokens_per_month'] > 0 && $totalTokens >= $plan['max_estimated_tokens_per_month']) {
            return [
                'allowed' => false,
                'reason' => 'Monthly token limit exceeded'
            ];
        }

        return ['allowed' => true];
    }

    public static function getCurrentUsage($tenantId) {
        require_once __DIR__ . '/../models/TenantUsage.php';

        $currentMonth = date('Y-m');
        $tenantUsageModel = new TenantUsage();
        $usage = $tenantUsageModel->getByTenantAndMonth($tenantId, $currentMonth);

        if (!$usage) {
            return [
                'requests_count' => 0,
                'estimated_tokens_input' => 0,
                'estimated_tokens_output' => 0,
                'api_calls_count' => 0
            ];
        }

        return $usage;
    }

    public static function logToFile($message, $logFile = 'app.log') {
        $logPath = __DIR__ . '/../../storage/logs/' . $logFile;
        $logDir = dirname($logPath);

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[{$timestamp}] {$message}\n";

        file_put_contents($logPath, $logMessage, FILE_APPEND);
    }
}
