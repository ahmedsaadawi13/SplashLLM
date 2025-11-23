<?php
// FILE: /app/controllers/DashboardController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Assistant.php';
require_once __DIR__ . '/../models/Conversation.php';
require_once __DIR__ . '/../models/TenantUsage.php';
require_once __DIR__ . '/../models/LlmCall.php';

class DashboardController extends Controller {

    public function index() {
        $this->requireAuth();

        $tenantId = $this->tenantId();

        $assistantModel = new Assistant();
        $conversationModel = new Conversation();
        $tenantUsageModel = new TenantUsage();
        $llmCallModel = new LlmCall();

        $totalAssistants = $assistantModel->countByTenant($tenantId);
        $totalConversations = $conversationModel->countByTenant($tenantId);

        $currentMonth = date('Y-m');
        $usage = $tenantUsageModel->getByTenantAndMonth($tenantId, $currentMonth);

        $requestsThisMonth = $usage['requests_count'] ?? 0;
        $tokensThisMonth = ($usage['estimated_tokens_input'] ?? 0) + ($usage['estimated_tokens_output'] ?? 0);

        $recentAssistants = $assistantModel->getByTenant($tenantId, 'active');
        if (count($recentAssistants) > 5) {
            $recentAssistants = array_slice($recentAssistants, 0, 5);
        }

        $recentConversations = $conversationModel->getByTenant($tenantId, 10);

        $requestsPerDay = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $requestsPerDay[$date] = 0;
        }

        $data = [
            'totalAssistants' => $totalAssistants,
            'totalConversations' => $totalConversations,
            'requestsThisMonth' => $requestsThisMonth,
            'tokensThisMonth' => $tokensThisMonth,
            'recentAssistants' => $recentAssistants,
            'recentConversations' => $recentConversations,
            'requestsPerDay' => $requestsPerDay
        ];

        $this->view('dashboard/index', $data);
    }
}
