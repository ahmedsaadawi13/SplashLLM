<?php
// FILE: /app/controllers/KnowledgeController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/KnowledgeSource.php';
require_once __DIR__ . '/../models/KnowledgeChunk.php';
require_once __DIR__ . '/../helpers/FileUploadHelper.php';

class KnowledgeController extends Controller {

    public function index() {
        $this->requireRole(['tenant_admin', 'developer', 'analyst']);

        $tenantId = $this->tenantId();
        $knowledgeSourceModel = new KnowledgeSource();

        $sources = $knowledgeSourceModel->getByTenant($tenantId);

        $this->view('knowledge/index', ['sources' => $sources]);
    }

    public function create() {
        $this->requireRole(['tenant_admin', 'developer']);

        if (Request::isPost()) {
            CSRF::check();

            $tenantId = $this->tenantId();

            $name = Request::post('name');
            $sourceType = Request::post('source_type', 'manual_text');
            $content = Request::post('content', '');

            $knowledgeSourceModel = new KnowledgeSource();
            $sourceId = $knowledgeSourceModel->createSource([
                'tenant_id' => $tenantId,
                'name' => $name,
                'source_type' => $sourceType,
                'status' => 'ready',
                'config_json' => null,
                'created_by_user_id' => Auth::id()
            ]);

            $this->processContent($sourceId, $tenantId, $content);

            Session::flash('success', 'Knowledge source created successfully');
            $this->redirect('/knowledge');
            return;
        }

        $this->view('knowledge/create');
    }

    public function view($id) {
        $this->requireRole(['tenant_admin', 'developer', 'analyst']);

        $tenantId = $this->tenantId();
        $knowledgeSourceModel = new KnowledgeSource();

        $source = $knowledgeSourceModel->find($id);

        if (!$source || $source['tenant_id'] != $tenantId) {
            Session::flash('error', 'Knowledge source not found');
            $this->redirect('/knowledge');
            return;
        }

        $knowledgeChunkModel = new KnowledgeChunk();
        $chunks = $knowledgeChunkModel->getBySource($id, $tenantId);

        $this->view('knowledge/view', [
            'source' => $source,
            'chunks' => $chunks
        ]);
    }

    public function delete($id) {
        $this->requireRole(['tenant_admin']);

        CSRF::check();

        $tenantId = $this->tenantId();
        $knowledgeSourceModel = new KnowledgeSource();

        $source = $knowledgeSourceModel->find($id);

        if (!$source || $source['tenant_id'] != $tenantId) {
            Session::flash('error', 'Knowledge source not found');
            $this->redirect('/knowledge');
            return;
        }

        $knowledgeChunkModel = new KnowledgeChunk();
        $knowledgeChunkModel->deleteBySource($id, $tenantId);

        $knowledgeSourceModel->delete($id);

        Session::flash('success', 'Knowledge source deleted successfully');
        $this->redirect('/knowledge');
    }

    private function processContent($sourceId, $tenantId, $content) {
        $chunks = $this->splitIntoChunks($content, 500);

        $knowledgeChunkModel = new KnowledgeChunk();

        foreach ($chunks as $chunkText) {
            $knowledgeChunkModel->createChunk([
                'tenant_id' => $tenantId,
                'source_id' => $sourceId,
                'content_text' => $chunkText,
                'embedding_vector' => null,
                'metadata_json' => null
            ]);
        }
    }

    private function splitIntoChunks($text, $maxWords = 500) {
        $paragraphs = preg_split('/\n\n+/', trim($text));
        $chunks = [];
        $currentChunk = '';
        $currentWordCount = 0;

        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);
            if (empty($paragraph)) {
                continue;
            }

            $wordCount = str_word_count($paragraph);

            if ($currentWordCount + $wordCount > $maxWords && !empty($currentChunk)) {
                $chunks[] = trim($currentChunk);
                $currentChunk = $paragraph;
                $currentWordCount = $wordCount;
            } else {
                $currentChunk .= "\n\n" . $paragraph;
                $currentWordCount += $wordCount;
            }
        }

        if (!empty($currentChunk)) {
            $chunks[] = trim($currentChunk);
        }

        return $chunks;
    }
}
