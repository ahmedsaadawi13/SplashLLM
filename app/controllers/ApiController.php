<?php
// FILE: /app/controllers/ApiController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/TenantApiKey.php';

class ApiController extends Controller {

    public function index() {
        $this->requireRole(['tenant_admin', 'developer']);

        $tenantId = $this->tenantId();
        $apiKeyModel = new TenantApiKey();

        $apiKeys = $apiKeyModel->getByTenant($tenantId);

        $this->view('api/index', ['apiKeys' => $apiKeys]);
    }

    public function create() {
        $this->requireRole(['tenant_admin', 'developer']);

        if (Request::isPost()) {
            CSRF::check();

            $tenantId = $this->tenantId();

            $validation = $this->validate(Request::all(), [
                'label' => 'required|max:255'
            ]);

            if (!$validation['valid']) {
                Session::flash('error', 'Validation failed');
                $this->redirect('/api');
                return;
            }

            $apiKeyModel = new TenantApiKey();
            $apiKeyId = $apiKeyModel->createApiKey([
                'tenant_id' => $tenantId,
                'label' => Request::post('label'),
                'is_active' => 1,
                'allowed_origins_json' => Request::post('allowed_origins') ? json_encode(explode("\n", Request::post('allowed_origins'))) : null,
                'rate_limit_per_minute' => Request::post('rate_limit_per_minute', 60)
            ]);

            $newKey = $apiKeyModel->find($apiKeyId);

            Session::flash('success', 'API Key created successfully');
            Session::flash('new_api_key', $newKey['api_key']);
            $this->redirect('/api');
            return;
        }

        $this->view('api/create');
    }

    public function revoke($id) {
        $this->requireRole(['tenant_admin']);

        CSRF::check();

        $tenantId = $this->tenantId();
        $apiKeyModel = new TenantApiKey();

        $apiKey = $apiKeyModel->find($id);

        if (!$apiKey || $apiKey['tenant_id'] != $tenantId) {
            Session::flash('error', 'API Key not found');
            $this->redirect('/api');
            return;
        }

        $apiKeyModel->revokeApiKey($id, $tenantId);

        Session::flash('success', 'API Key revoked successfully');
        $this->redirect('/api');
    }
}
