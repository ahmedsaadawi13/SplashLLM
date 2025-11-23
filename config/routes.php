<?php
// FILE: /config/routes.php

// Auth routes
Router::get('', 'AuthController', 'login');
Router::get('auth/login', 'AuthController', 'login');
Router::post('auth/login', 'AuthController', 'login');
Router::get('auth/logout', 'AuthController', 'logout');

// Dashboard
Router::get('dashboard', 'DashboardController', 'index');

// Assistants
Router::get('assistants', 'AssistantController', 'index');
Router::get('assistants/create', 'AssistantController', 'create');
Router::post('assistants/create', 'AssistantController', 'create');
Router::get('assistants/{id}/edit', 'AssistantController', 'edit');
Router::post('assistants/{id}/edit', 'AssistantController', 'edit');
Router::get('assistants/{id}/test', 'AssistantController', 'test');
Router::post('assistants/{id}/test', 'AssistantController', 'test');
Router::post('assistants/{id}/delete', 'AssistantController', 'delete');

// Prompt Templates
Router::get('prompts', 'PromptTemplateController', 'index');
Router::get('prompts/create', 'PromptTemplateController', 'create');
Router::post('prompts/create', 'PromptTemplateController', 'create');
Router::get('prompts/{id}/edit', 'PromptTemplateController', 'edit');
Router::post('prompts/{id}/edit', 'PromptTemplateController', 'edit');
Router::post('prompts/{id}/preview', 'PromptTemplateController', 'preview');

// Knowledge
Router::get('knowledge', 'KnowledgeController', 'index');
Router::get('knowledge/create', 'KnowledgeController', 'create');
Router::post('knowledge/create', 'KnowledgeController', 'create');
Router::get('knowledge/{id}', 'KnowledgeController', 'view');
Router::post('knowledge/{id}/delete', 'KnowledgeController', 'delete');

// Conversations
Router::get('conversations', 'ConversationController', 'index');
Router::get('conversations/{id}', 'ConversationController', 'view');
Router::post('conversations/{id}/close', 'ConversationController', 'close');

// API Keys
Router::get('api', 'ApiController', 'index');
Router::get('api/create', 'ApiController', 'create');
Router::post('api/create', 'ApiController', 'create');
Router::post('api/{id}/revoke', 'ApiController', 'revoke');

// Billing
Router::get('billing', 'BillingController', 'index');

// Users
Router::get('users', 'UserController', 'index');
Router::get('users/create', 'UserController', 'create');
Router::post('users/create', 'UserController', 'create');
Router::get('users/{id}/edit', 'UserController', 'edit');
Router::post('users/{id}/edit', 'UserController', 'edit');

// Public Chat Interface
Router::get('chat/{slug}', 'ChatController', 'interface');
Router::post('chat/{slug}/send', 'ChatController', 'send');

// API v1 Endpoints
Router::post('api/v1/llm/chat', 'ApiV1Controller', 'chat');
Router::post('api/v1/knowledge/query', 'ApiV1Controller', 'knowledgeQuery');
Router::get('api/v1/usage', 'ApiV1Controller', 'usage');
