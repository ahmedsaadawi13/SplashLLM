-- FILE: /database.sql
-- SplashLLM Multi-Tenant LLM SaaS Platform
-- Database Schema with Seed Data

CREATE DATABASE IF NOT EXISTS splashllm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE splashllm;

-- ========================================
-- CORE TABLES
-- ========================================

-- Tenants (Companies using the platform)
CREATE TABLE IF NOT EXISTS tenants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL,
    status ENUM('active', 'suspended', 'canceled') NOT NULL DEFAULT 'active',
    settings_json TEXT,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_slug (slug),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('platform_admin', 'tenant_admin', 'developer', 'analyst', 'end_user') NOT NULL DEFAULT 'end_user',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    last_login_at DATETIME,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- SUBSCRIPTION & BILLING TABLES
-- ========================================

-- Plans
CREATE TABLE IF NOT EXISTS plans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price_monthly DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    price_yearly DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    max_assistants INT NOT NULL DEFAULT 5,
    max_users INT NOT NULL DEFAULT 10,
    max_requests_per_month INT NOT NULL DEFAULT 10000,
    max_estimated_tokens_per_month BIGINT NOT NULL DEFAULT 1000000,
    features_json TEXT,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tenant Subscriptions
CREATE TABLE IF NOT EXISTS tenant_subscriptions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    plan_id INT UNSIGNED NOT NULL,
    status ENUM('trialing', 'active', 'past_due', 'canceled') NOT NULL DEFAULT 'active',
    start_date DATE NOT NULL,
    end_date DATE,
    renewal_date DATE,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_plan (plan_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tenant Usage Tracking
CREATE TABLE IF NOT EXISTS tenant_usage (
    tenant_id INT UNSIGNED NOT NULL,
    month CHAR(7) NOT NULL COMMENT 'Format: YYYY-MM',
    requests_count INT NOT NULL DEFAULT 0,
    estimated_tokens_input BIGINT NOT NULL DEFAULT 0,
    estimated_tokens_output BIGINT NOT NULL DEFAULT 0,
    api_calls_count INT NOT NULL DEFAULT 0,
    assistants_count INT NOT NULL DEFAULT 0,
    users_count INT NOT NULL DEFAULT 0,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (tenant_id, month),
    INDEX idx_month (month)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- LLM PROVIDER & MODEL TABLES
-- ========================================

-- LLM Providers
CREATE TABLE IF NOT EXISTS llm_providers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NULL COMMENT 'NULL for global providers',
    provider_name VARCHAR(100) NOT NULL COMMENT 'openai, anthropic, azure_openai, custom_http',
    label VARCHAR(255) NOT NULL,
    config_json TEXT COMMENT 'base_url, api_key placeholder, model list',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_provider_name (provider_name),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- LLM Models
CREATE TABLE IF NOT EXISTS llm_models (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NULL COMMENT 'NULL for global models',
    provider_id INT UNSIGNED NOT NULL,
    model_name VARCHAR(100) NOT NULL COMMENT 'e.g., gpt-4.1, claude-3.5-sonnet',
    display_name VARCHAR(255) NOT NULL,
    input_token_price DECIMAL(10,6) NOT NULL DEFAULT 0.000000,
    output_token_price DECIMAL(10,6) NOT NULL DEFAULT 0.000000,
    max_tokens INT NOT NULL DEFAULT 4096,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_provider (provider_id),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- ASSISTANT & TOOL TABLES
-- ========================================

-- Assistants (Bots)
CREATE TABLE IF NOT EXISTS assistants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT,
    default_model_id INT UNSIGNED NOT NULL,
    temperature DECIMAL(3,2) NOT NULL DEFAULT 0.70,
    top_p DECIMAL(3,2) NOT NULL DEFAULT 1.00,
    max_tokens INT NOT NULL DEFAULT 1000,
    system_prompt TEXT,
    visibility ENUM('private', 'internal', 'public_link') NOT NULL DEFAULT 'private',
    status ENUM('active', 'archived') NOT NULL DEFAULT 'active',
    created_by_user_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    UNIQUE KEY unique_tenant_slug (tenant_id, slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Assistant Tools
CREATE TABLE IF NOT EXISTS assistant_tools (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    assistant_id INT UNSIGNED NOT NULL,
    tool_type ENUM('http_webhook', 'internal_function', 'knowledge_search') NOT NULL,
    name VARCHAR(255) NOT NULL,
    config_json TEXT,
    is_enabled BOOLEAN NOT NULL DEFAULT TRUE,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_assistant (assistant_id),
    INDEX idx_enabled (is_enabled)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- PROMPT TEMPLATE TABLES
-- ========================================

-- Prompt Templates
CREATE TABLE IF NOT EXISTS prompt_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT,
    template_text TEXT NOT NULL,
    variables_json TEXT COMMENT 'Array of variable names',
    is_system_prompt BOOLEAN NOT NULL DEFAULT FALSE,
    created_by_user_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Prompt Template Versions
CREATE TABLE IF NOT EXISTS prompt_template_versions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    prompt_template_id INT UNSIGNED NOT NULL,
    version_number INT NOT NULL,
    template_text TEXT NOT NULL,
    variables_json TEXT,
    created_by_user_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_template (prompt_template_id),
    INDEX idx_version (version_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- KNOWLEDGE BASE TABLES
-- ========================================

-- Knowledge Sources
CREATE TABLE IF NOT EXISTS knowledge_sources (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    source_type ENUM('file', 'url', 'manual_text') NOT NULL,
    status ENUM('ready', 'processing', 'failed') NOT NULL DEFAULT 'ready',
    config_json TEXT,
    created_by_user_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Knowledge Chunks
CREATE TABLE IF NOT EXISTS knowledge_chunks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    source_id INT UNSIGNED NOT NULL,
    content_text TEXT NOT NULL,
    embedding_vector TEXT COMMENT 'Store as TEXT or JSON - no real embedding for now',
    metadata_json TEXT,
    created_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_source (source_id),
    FULLTEXT idx_content (content_text)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Assistant Knowledge Mapping
CREATE TABLE IF NOT EXISTS assistant_knowledge (
    assistant_id INT UNSIGNED NOT NULL,
    source_id INT UNSIGNED NOT NULL,
    tenant_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (assistant_id, source_id),
    INDEX idx_tenant (tenant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- CONVERSATION & MESSAGE TABLES
-- ========================================

-- Conversations
CREATE TABLE IF NOT EXISTS conversations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    assistant_id INT UNSIGNED NOT NULL,
    started_by_user_id INT UNSIGNED NULL,
    external_user_id VARCHAR(255) NULL COMMENT 'For API-based external systems',
    title VARCHAR(500),
    status ENUM('active', 'closed', 'archived') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    closed_at DATETIME NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_assistant (assistant_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Messages
CREATE TABLE IF NOT EXISTS messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    conversation_id INT UNSIGNED NOT NULL,
    sender_type ENUM('user', 'assistant', 'system') NOT NULL,
    sender_user_id INT UNSIGNED NULL,
    role ENUM('system', 'user', 'assistant', 'tool') NOT NULL,
    content TEXT NOT NULL,
    tool_name VARCHAR(100) NULL,
    metadata_json TEXT,
    created_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_conversation (conversation_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- LLM Call Logs
CREATE TABLE IF NOT EXISTS llm_calls (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    conversation_id INT UNSIGNED NULL,
    assistant_id INT UNSIGNED NOT NULL,
    model_id INT UNSIGNED NOT NULL,
    request_payload_json TEXT,
    response_payload_json TEXT,
    estimated_input_tokens INT NOT NULL DEFAULT 0,
    estimated_output_tokens INT NOT NULL DEFAULT 0,
    status ENUM('success', 'error') NOT NULL DEFAULT 'success',
    error_message TEXT NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_conversation (conversation_id),
    INDEX idx_assistant (assistant_id),
    INDEX idx_created (created_at),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- API & INTEGRATION TABLES
-- ========================================

-- Tenant API Keys
CREATE TABLE IF NOT EXISTS tenant_api_keys (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NOT NULL,
    api_key VARCHAR(255) NOT NULL UNIQUE,
    label VARCHAR(255) NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    allowed_origins_json TEXT,
    rate_limit_per_minute INT NOT NULL DEFAULT 60,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_api_key (api_key),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- AUDIT & ACTIVITY TABLES
-- ========================================

-- Activity Logs
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT UNSIGNED NULL,
    user_id INT UNSIGNED NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(100) NOT NULL,
    entity_id INT UNSIGNED NULL,
    details_json TEXT,
    ip_address VARCHAR(45),
    user_agent VARCHAR(500),
    created_at DATETIME NOT NULL,
    INDEX idx_tenant (tenant_id),
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_entity (entity_type, entity_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- SEED DATA
-- ========================================

-- Insert Plans
INSERT INTO plans (name, price_monthly, price_yearly, max_assistants, max_users, max_requests_per_month, max_estimated_tokens_per_month, features_json, created_at, updated_at) VALUES
('Free', 0.00, 0.00, 2, 2, 1000, 100000, '["basic_support"]', NOW(), NOW()),
('Pro', 29.00, 290.00, 10, 10, 50000, 5000000, '["knowledge_base","api_access","priority_support"]', NOW(), NOW()),
('Enterprise', 99.00, 990.00, 50, 50, 500000, 50000000, '["knowledge_base","api_access","multiple_providers","custom_domains","dedicated_support"]', NOW(), NOW());

-- Insert Demo Tenant
INSERT INTO tenants (name, slug, email, status, settings_json, created_at, updated_at) VALUES
('Demo Company', 'demo-company', 'admin@democompany.com', 'active', NULL, NOW(), NOW());

-- Insert Platform Admin User (password: admin123)
INSERT INTO users (tenant_id, name, email, password, role, status, created_at, updated_at) VALUES
(NULL, 'Platform Admin', 'admin@splashllm.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'platform_admin', 'active', NOW(), NOW());

-- Insert Demo Tenant Users (password: demo123)
INSERT INTO users (tenant_id, name, email, password, role, status, created_at, updated_at) VALUES
(1, 'Demo Admin', 'admin@democompany.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'tenant_admin', 'active', NOW(), NOW()),
(1, 'Demo Developer', 'developer@democompany.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'developer', 'active', NOW(), NOW()),
(1, 'Demo Analyst', 'analyst@democompany.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'analyst', 'active', NOW(), NOW());

-- Insert Demo Subscription
INSERT INTO tenant_subscriptions (tenant_id, plan_id, status, start_date, end_date, renewal_date, created_at, updated_at) VALUES
(1, 2, 'active', DATE_SUB(NOW(), INTERVAL 15 DAY), DATE_ADD(NOW(), INTERVAL 1 YEAR), DATE_ADD(NOW(), INTERVAL 1 MONTH), NOW(), NOW());

-- Insert Global LLM Providers
INSERT INTO llm_providers (tenant_id, provider_name, label, config_json, is_active, created_at, updated_at) VALUES
(NULL, 'openai', 'OpenAI', '{"base_url":"https://api.openai.com/v1","supports_streaming":true}', TRUE, NOW(), NOW()),
(NULL, 'anthropic', 'Anthropic', '{"base_url":"https://api.anthropic.com","supports_streaming":true}', TRUE, NOW(), NOW()),
(NULL, 'azure_openai', 'Azure OpenAI', '{"base_url":"https://your-resource.openai.azure.com","supports_streaming":true}', TRUE, NOW(), NOW());

-- Insert Global LLM Models
INSERT INTO llm_models (tenant_id, provider_id, model_name, display_name, input_token_price, output_token_price, max_tokens, is_active, created_at, updated_at) VALUES
(NULL, 1, 'gpt-4.1', 'GPT-4.1', 0.000030, 0.000060, 8192, TRUE, NOW(), NOW()),
(NULL, 1, 'gpt-4.1-mini', 'GPT-4.1 Mini', 0.000015, 0.000060, 16384, TRUE, NOW(), NOW()),
(NULL, 2, 'claude-3.5-sonnet', 'Claude 3.5 Sonnet', 0.000003, 0.000015, 200000, TRUE, NOW(), NOW()),
(NULL, 2, 'claude-3-opus', 'Claude 3 Opus', 0.000015, 0.000075, 200000, TRUE, NOW(), NOW());

-- Insert Demo Assistant
INSERT INTO assistants (tenant_id, name, slug, description, default_model_id, temperature, top_p, max_tokens, system_prompt, visibility, status, created_by_user_id, created_at, updated_at) VALUES
(1, 'SupportBot', 'support-bot', 'Helpful customer support assistant', 1, 0.70, 1.00, 1500, 'You are a helpful customer support assistant. Be friendly, professional, and concise. Help users with their questions and guide them to solutions.', 'internal', 'active', 2, NOW(), NOW());

-- Insert Demo Prompt Template
INSERT INTO prompt_templates (tenant_id, name, category, description, template_text, variables_json, is_system_prompt, created_by_user_id, created_at, updated_at) VALUES
(1, 'Product Marketing Copy', 'marketing', 'Generate marketing copy for products', 'Create compelling marketing copy for {{product_name}}. The tone should be {{tone}} and highlight these key features: {{features}}. Target audience: {{audience}}.', '["product_name","tone","features","audience"]', FALSE, 2, NOW(), NOW());

-- Insert Demo Prompt Template Version
INSERT INTO prompt_template_versions (tenant_id, prompt_template_id, version_number, template_text, variables_json, created_by_user_id, created_at) VALUES
(1, 1, 1, 'Create compelling marketing copy for {{product_name}}. The tone should be {{tone}} and highlight these key features: {{features}}. Target audience: {{audience}}.', '["product_name","tone","features","audience"]', 2, NOW());

-- Insert Demo Knowledge Source
INSERT INTO knowledge_sources (tenant_id, name, source_type, status, config_json, created_by_user_id, created_at, updated_at) VALUES
(1, 'Product Documentation', 'manual_text', 'ready', NULL, 2, NOW(), NOW());

-- Insert Demo Knowledge Chunks
INSERT INTO knowledge_chunks (tenant_id, source_id, content_text, embedding_vector, metadata_json, created_at) VALUES
(1, 1, 'SplashLLM is a multi-tenant LLM SaaS platform that allows companies to create and manage AI assistants. Key features include: custom system prompts, knowledge base integration, conversation tracking, and usage analytics.', NULL, NULL, NOW()),
(1, 1, 'To create an assistant in SplashLLM: 1) Navigate to the Assistants page, 2) Click "Create New Assistant", 3) Configure the name, slug, and model settings, 4) Set the system prompt, 5) Optionally attach knowledge sources, 6) Save and test your assistant.', NULL, NULL, NOW()),
(1, 1, 'API Usage: Use the X-API-KEY header for authentication. The chat endpoint is POST /api/v1/llm/chat with body containing assistant_slug and messages array. Rate limits apply based on your subscription plan.', NULL, NULL, NOW());

-- Link Knowledge to Assistant
INSERT INTO assistant_knowledge (assistant_id, source_id, tenant_id, created_at) VALUES
(1, 1, 1, NOW());

-- Insert Demo API Key
INSERT INTO tenant_api_keys (tenant_id, api_key, label, is_active, allowed_origins_json, rate_limit_per_minute, created_at, updated_at) VALUES
(1, 'sk_demo_1234567890abcdef1234567890abcdef', 'Demo API Key', TRUE, NULL, 60, NOW(), NOW());

-- Insert Initial Usage Record
INSERT INTO tenant_usage (tenant_id, month, requests_count, estimated_tokens_input, estimated_tokens_output, api_calls_count, assistants_count, users_count, updated_at) VALUES
(1, DATE_FORMAT(NOW(), '%Y-%m'), 0, 0, 0, 0, 1, 3, NOW());

-- ========================================
-- COMPLETION
-- ========================================

SELECT 'Database schema created successfully!' AS message;
SELECT 'Default credentials:' AS info;
SELECT 'Platform Admin: admin@splashllm.com / admin123' AS credentials;
SELECT 'Tenant Admin: admin@democompany.com / demo123' AS credentials;
SELECT 'Developer: developer@democompany.com / demo123' AS credentials;
