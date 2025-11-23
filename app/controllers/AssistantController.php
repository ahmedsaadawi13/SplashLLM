<?php
// FILE: /app/controllers/AssistantController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Assistant.php';
require_once __DIR__ . '/../models/LlmModel.php';
require_once __DIR__ . '/../models/AssistantTool.php';
require_once __DIR__ . '/../models/KnowledgeSource.php';
require_once __DIR__ . '/../helpers/LlmRouterHelper.php';

class AssistantController extends Controller {

    public function index() {
        $this->requireRole(['tenant_admin', 'developer', 'analyst']);

        $tenantId = $this->tenantId();
        $assistantModel = new Assistant();

        $assistants = $assistantModel->getByTenant($tenantId);

        $this->view('assistants/index', ['assistants' => $assistants]);
    }

    public function create() {
        $this->requireRole(['tenant_admin', 'developer']);

        if (Request::isPost()) {
            CSRF::check();

            $tenantId = $this->tenantId();

            $validation = $this->validate(Request::all(), [
                'name' => 'required|max:255',
                'slug' => 'required|slug|max:255',
                'default_model_id' => 'required|integer',
                'temperature' => 'numeric',
                'max_tokens' => 'integer'
            ]);

            if (!$validation['valid']) {
                Session::flash('error', 'Validation failed: ' . implode(', ', array_values($validation['errors'])[0]));
                $this->redirect('/assistants/create');
                return;
            }

            $assistantModel = new Assistant();
            $existing = $assistantModel->getBySlug(Request::post('slug'), $tenantId);

            if ($existing) {
                Session::flash('error', 'Assistant with this slug already exists');
                $this->redirect('/assistants/create');
                return;
            }

            $data = [
                'tenant_id' => $tenantId,
                'name' => Request::post('name'),
                'slug' => Request::post('slug'),
                'description' => Request::post('description', ''),
                'default_model_id' => Request::post('default_model_id'),
                'temperature' => Request::post('temperature', 0.7),
                'top_p' => Request::post('top_p', 1.0),
                'max_tokens' => Request::post('max_tokens', 1000),
                'system_prompt' => Request::post('system_prompt', ''),
                'visibility' => Request::post('visibility', 'private'),
                'status' => 'active',
                'created_by_user_id' => Auth::id()
            ];

            $assistantId = $assistantModel->createAssistant($data);

            Session::flash('success', 'Assistant created successfully');
            $this->redirect('/assistants/' . $assistantId . '/edit');
            return;
        }

        $llmModelModel = new LlmModel();
        $models = $llmModelModel->getAllAvailable($this->tenantId());

        $this->view('assistants/create', ['models' => $models]);
    }

    public function edit($id) {
        $this->requireRole(['tenant_admin', 'developer']);

        $tenantId = $this->tenantId();
        $assistantModel = new Assistant();

        $assistant = $assistantModel->getWithModel($id, $tenantId);

        if (!$assistant) {
            Session::flash('error', 'Assistant not found');
            $this->redirect('/assistants');
            return;
        }

        if (Request::isPost()) {
            CSRF::check();

            $validation = $this->validate(Request::all(), [
                'name' => 'required|max:255',
                'default_model_id' => 'required|integer',
                'temperature' => 'numeric',
                'max_tokens' => 'integer'
            ]);

            if (!$validation['valid']) {
                Session::flash('error', 'Validation failed');
                $this->redirect('/assistants/' . $id . '/edit');
                return;
            }

            $data = [
                'name' => Request::post('name'),
                'description' => Request::post('description', ''),
                'default_model_id' => Request::post('default_model_id'),
                'temperature' => Request::post('temperature', 0.7),
                'top_p' => Request::post('top_p', 1.0),
                'max_tokens' => Request::post('max_tokens', 1000),
                'system_prompt' => Request::post('system_prompt', ''),
                'visibility' => Request::post('visibility', 'private'),
                'status' => Request::post('status', 'active')
            ];

            $assistantModel->updateAssistant($id, $data);

            Session::flash('success', 'Assistant updated successfully');
            $this->redirect('/assistants/' . $id . '/edit');
            return;
        }

        $llmModelModel = new LlmModel();
        $models = $llmModelModel->getAllAvailable($tenantId);

        $assistantToolModel = new AssistantTool();
        $tools = $assistantToolModel->getByAssistant($id, $tenantId);

        $knowledgeSourceModel = new KnowledgeSource();
        $attachedKnowledge = $knowledgeSourceModel->getByAssistant($id, $tenantId);
        $allKnowledge = $knowledgeSourceModel->getByTenant($tenantId);

        $this->view('assistants/edit', [
            'assistant' => $assistant,
            'models' => $models,
            'tools' => $tools,
            'attachedKnowledge' => $attachedKnowledge,
            'allKnowledge' => $allKnowledge
        ]);
    }

    public function test($id) {
        $this->requireRole(['tenant_admin', 'developer']);

        $tenantId = $this->tenantId();
        $assistantModel = new Assistant();

        $assistant = $assistantModel->getWithModel($id, $tenantId);

        if (!$assistant) {
            Response::error('Assistant not found', 404);
            return;
        }

        if (Request::isPost()) {
            $userMessage = Request::post('message');

            if (empty($userMessage)) {
                Response::error('Message is required');
                return;
            }

            $messages = [
                ['role' => 'user', 'content' => $userMessage]
            ];

            $result = LlmRouterHelper::routeToProvider($assistant, $messages, $tenantId);

            if ($result['success']) {
                Response::success([
                    'reply' => $result['content'],
                    'usage' => $result['usage'] ?? null
                ]);
            } else {
                Response::error($result['error'] ?? 'Failed to get response');
            }

            return;
        }

        $this->view('assistants/test', ['assistant' => $assistant]);
    }

    public function delete($id) {
        $this->requireRole(['tenant_admin']);

        CSRF::check();

        $tenantId = $this->tenantId();
        $assistantModel = new Assistant();

        $assistant = $assistantModel->find($id);

        if (!$assistant || $assistant['tenant_id'] != $tenantId) {
            Session::flash('error', 'Assistant not found');
            $this->redirect('/assistants');
            return;
        }

        $assistantModel->updateAssistant($id, ['status' => 'archived']);

        Session::flash('success', 'Assistant archived successfully');
        $this->redirect('/assistants');
    }
}
