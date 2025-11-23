<?php
// FILE: /app/controllers/PromptTemplateController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/PromptTemplate.php';
require_once __DIR__ . '/../models/PromptTemplateVersion.php';
require_once __DIR__ . '/../helpers/PromptHelper.php';

class PromptTemplateController extends Controller {

    public function index() {
        $this->requireRole(['tenant_admin', 'developer', 'analyst']);

        $tenantId = $this->tenantId();
        $promptTemplateModel = new PromptTemplate();

        $templates = $promptTemplateModel->getWithVersionCount($tenantId);

        $this->view('prompts/index', ['templates' => $templates]);
    }

    public function create() {
        $this->requireRole(['tenant_admin', 'developer']);

        if (Request::isPost()) {
            CSRF::check();

            $tenantId = $this->tenantId();

            $validation = $this->validate(Request::all(), [
                'name' => 'required|max:255',
                'category' => 'required|max:100',
                'template_text' => 'required'
            ]);

            if (!$validation['valid']) {
                Session::flash('error', 'Validation failed');
                $this->redirect('/prompts/create');
                return;
            }

            $templateText = Request::post('template_text');
            $variables = PromptHelper::extractVariables($templateText);

            $promptTemplateModel = new PromptTemplate();
            $templateId = $promptTemplateModel->createTemplate([
                'tenant_id' => $tenantId,
                'name' => Request::post('name'),
                'category' => Request::post('category'),
                'description' => Request::post('description', ''),
                'template_text' => $templateText,
                'variables_json' => json_encode($variables),
                'is_system_prompt' => Request::post('is_system_prompt', 0),
                'created_by_user_id' => Auth::id()
            ]);

            $versionModel = new PromptTemplateVersion();
            $versionModel->createVersion([
                'tenant_id' => $tenantId,
                'prompt_template_id' => $templateId,
                'version_number' => 1,
                'template_text' => $templateText,
                'variables_json' => json_encode($variables),
                'created_by_user_id' => Auth::id()
            ]);

            Session::flash('success', 'Prompt template created successfully');
            $this->redirect('/prompts/' . $templateId . '/edit');
            return;
        }

        $this->view('prompts/create');
    }

    public function edit($id) {
        $this->requireRole(['tenant_admin', 'developer']);

        $tenantId = $this->tenantId();
        $promptTemplateModel = new PromptTemplate();

        $template = $promptTemplateModel->find($id);

        if (!$template || $template['tenant_id'] != $tenantId) {
            Session::flash('error', 'Template not found');
            $this->redirect('/prompts');
            return;
        }

        if (Request::isPost()) {
            CSRF::check();

            $templateText = Request::post('template_text');
            $variables = PromptHelper::extractVariables($templateText);

            $data = [
                'name' => Request::post('name'),
                'category' => Request::post('category'),
                'description' => Request::post('description', ''),
                'template_text' => $templateText,
                'variables_json' => json_encode($variables),
                'is_system_prompt' => Request::post('is_system_prompt', 0)
            ];

            $promptTemplateModel->updateTemplate($id, $data);

            if (Request::post('create_version') === '1') {
                $versionModel = new PromptTemplateVersion();
                $nextVersion = $versionModel->getNextVersionNumber($id, $tenantId);

                $versionModel->createVersion([
                    'tenant_id' => $tenantId,
                    'prompt_template_id' => $id,
                    'version_number' => $nextVersion,
                    'template_text' => $templateText,
                    'variables_json' => json_encode($variables),
                    'created_by_user_id' => Auth::id()
                ]);
            }

            Session::flash('success', 'Prompt template updated successfully');
            $this->redirect('/prompts/' . $id . '/edit');
            return;
        }

        $versionModel = new PromptTemplateVersion();
        $versions = $versionModel->getByTemplate($id, $tenantId);

        $this->view('prompts/edit', [
            'template' => $template,
            'versions' => $versions
        ]);
    }

    public function preview($id) {
        $this->requireRole(['tenant_admin', 'developer']);

        $tenantId = $this->tenantId();
        $promptTemplateModel = new PromptTemplate();

        $template = $promptTemplateModel->find($id);

        if (!$template || $template['tenant_id'] != $tenantId) {
            Response::error('Template not found', 404);
            return;
        }

        $sampleVars = Request::json();
        $preview = PromptHelper::previewTemplate($template['template_text'], $sampleVars);

        Response::success(['preview' => $preview]);
    }
}
