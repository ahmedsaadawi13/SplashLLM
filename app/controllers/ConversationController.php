<?php
// FILE: /app/controllers/ConversationController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Conversation.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/Assistant.php';

class ConversationController extends Controller {

    public function index() {
        $this->requireRole(['tenant_admin', 'developer', 'analyst']);

        $tenantId = $this->tenantId();
        $conversationModel = new Conversation();

        $page = Request::get('page', 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $conversations = $conversationModel->getByTenant($tenantId, $limit, $offset);
        $total = $conversationModel->countByTenant($tenantId);

        $paginator = new PaginatorHelper($total, $limit, $page);

        $this->view('conversations/index', [
            'conversations' => $conversations,
            'paginator' => $paginator
        ]);
    }

    public function view($id) {
        $this->requireRole(['tenant_admin', 'developer', 'analyst']);

        $tenantId = $this->tenantId();
        $conversationModel = new Conversation();

        $conversation = $conversationModel->find($id);

        if (!$conversation || $conversation['tenant_id'] != $tenantId) {
            Session::flash('error', 'Conversation not found');
            $this->redirect('/conversations');
            return;
        }

        $messageModel = new Message();
        $messages = $messageModel->getByConversation($id, $tenantId);

        $assistantModel = new Assistant();
        $assistant = $assistantModel->find($conversation['assistant_id']);

        $this->view('conversations/view', [
            'conversation' => $conversation,
            'messages' => $messages,
            'assistant' => $assistant
        ]);
    }

    public function close($id) {
        $this->requireRole(['tenant_admin', 'developer']);

        CSRF::check();

        $tenantId = $this->tenantId();
        $conversationModel = new Conversation();

        $conversation = $conversationModel->find($id);

        if (!$conversation || $conversation['tenant_id'] != $tenantId) {
            Session::flash('error', 'Conversation not found');
            $this->redirect('/conversations');
            return;
        }

        $conversationModel->closeConversation($id, $tenantId);

        Session::flash('success', 'Conversation closed successfully');
        $this->redirect('/conversations/' . $id);
    }
}
