<?php
// FILE: /app/controllers/BillingController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/TenantSubscription.php';
require_once __DIR__ . '/../models/TenantUsage.php';
require_once __DIR__ . '/../models/Plan.php';

class BillingController extends Controller {

    public function index() {
        $this->requireRole(['tenant_admin', 'developer', 'analyst']);

        $tenantId = $this->tenantId();

        $subscriptionModel = new TenantSubscription();
        $subscription = $subscriptionModel->getWithPlan($tenantId);

        $tenantUsageModel = new TenantUsage();
        $currentMonth = date('Y-m');
        $currentUsage = $tenantUsageModel->getByTenantAndMonth($tenantId, $currentMonth);

        $recentUsage = $tenantUsageModel->getRecentMonths($tenantId, 6);

        $planModel = new Plan();
        $availablePlans = $planModel->getAllActive();

        $this->view('billing/index', [
            'subscription' => $subscription,
            'currentUsage' => $currentUsage,
            'recentUsage' => $recentUsage,
            'availablePlans' => $availablePlans
        ]);
    }
}
