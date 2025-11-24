# SplashLLM - Multi-Tenant LLM SaaS Platform

A complete, production-ready multi-tenant SaaS platform for managing AI assistants, prompts, knowledge bases, and LLM integrations.

## 🚀 Features

### Core Functionality
- **Multi-Tenant Architecture** - Fully isolated tenant data with role-based access control
- **AI Assistants Management** - Create, configure, and deploy custom AI assistants
- **Prompt Templates** - Versioned prompt templates with variable substitution
- **Knowledge Base** - Attach documents and context to assistants (RAG-ready)
- **Conversation Tracking** - Full conversation history and analytics
- **API Gateway** - RESTful API for external integrations
- **Usage Tracking** - Request and token usage monitoring with quota enforcement
- **Subscription Management** - Plans, limits, and billing tracking

### Technical Features
- **Custom MVC Framework** - Lightweight, no external dependencies
- **PHP 7.0+ Compatible** - Works with PHP 7.x through 8.x
- **Security First** - CSRF protection, prepared statements, password hashing, role-based access
- **Session-Based Auth** - Secure authentication with proper session management
- **Simulated LLM Mode** - Test without external API calls
- **Extensible Design** - Easy to integrate with OpenAI, Anthropic, Azure OpenAI, or custom providers

## 📋 Requirements

- PHP 7.0 or higher (7.x - 8.x)
- MySQL 5.7+ or MariaDB 10.2+
- Apache or Nginx web server
- PHP Extensions:
  - pdo_mysql
  - mbstring
  - openssl
  - json
  - fileinfo
  - curl (for external LLM API calls)

## 🛠 Installation

### 1. Clone or Download

```bash
git clone https://github.com/ahmedsaadawi13/splash-llm.git
cd splash-llm
```

### 2. Configure Environment

```bash
cp .env.example .env
```

Edit `.env` and configure your database credentials:

```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=splashllm
DB_USER=your_db_user
DB_PASSWORD=your_db_password
```

### 3. Create Database & Import Schema

```bash
mysql -u your_db_user -p
```

```sql
CREATE DATABASE splashllm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;
```

```bash
mysql -u your_db_user -p splashllm < database.sql
```

### 4. Configure Web Server

#### Apache

Create a virtual host pointing to `/public` directory:

```apache
<VirtualHost *:80>
    ServerName splashllm.local
    DocumentRoot /path/to/splash-llm/public

    <Directory /path/to/splash-llm/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/splashllm_error.log
    CustomLog ${APACHE_LOG_DIR}/splashllm_access.log combined
</VirtualHost>
```

Enable mod_rewrite:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx

```nginx
server {
    listen 80;
    server_name splashllm.local;
    root /path/to/splash-llm/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

### 5. Set Permissions

```bash
chmod -R 755 /path/to/splash-llm
chmod -R 775 /path/to/splash-llm/storage
chown -R www-data:www-data /path/to/splash-llm/storage
```

### 6. Access the Application

Visit `http://splashllm.local` (or your configured domain)

## 🔐 Default Credentials

After database import, use these credentials to log in:

### Platform Admin
- **Email**: `admin@splashllm.com`
- **Password**: `admin123`
- **Role**: Platform Admin (manage all tenants)

### Demo Tenant Admin
- **Email**: `admin@democompany.com`
- **Password**: `demo123`
- **Role**: Tenant Admin

### Demo Developer
- **Email**: `developer@democompany.com`
- **Password**: `demo123`
- **Role**: Developer

### Demo Analyst
- **Email**: `analyst@democompany.com`
- **Password**: `demo123`
- **Role**: Analyst

**⚠️ IMPORTANT**: Change all default passwords immediately in production!

## 📖 User Guide

### Creating an Assistant

1. Log in as Tenant Admin or Developer
2. Navigate to **Assistants** → **Create New Assistant**
3. Configure:
   - Name and slug (used in URLs)
   - Select LLM model
   - Set temperature, max tokens
   - Write system prompt
   - Choose visibility (private/internal/public)
4. Save and test

### Using the API

#### Authentication

Include your API key in the `X-API-KEY` header:

```bash
curl -X POST https://your-domain.com/api/v1/llm/chat \
  -H "X-API-KEY: sk_your_api_key_here" \
  -H "Content-Type: application/json" \
  -d '{
    "assistant_slug": "support-bot",
    "messages": [
      {"role": "user", "content": "Hello, I need help"}
    ]
  }'
```

#### Response Format

```json
{
  "status": "success",
  "data": {
    "assistant_reply": "Hello! How can I assist you today?",
    "conversation_id": 123
  },
  "message": "Success",
  "code": 200
}
```

### API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/v1/llm/chat` | POST | Send chat messages to an assistant |
| `/api/v1/knowledge/query` | POST | Query knowledge base |
| `/api/v1/usage` | GET | Get current usage stats |

### Managing Knowledge Base

1. Go to **Knowledge** → **Create Knowledge Source**
2. Enter a name and paste content
3. Content is automatically split into chunks
4. Attach knowledge to assistants in assistant settings
5. Knowledge is automatically injected into context when relevant

### Prompt Templates

1. Navigate to **Prompts** → **Create Template**
2. Use `{{variable_name}}` syntax for variables
3. Save and use in assistants or API calls
4. Version history is automatically tracked

## 🔧 Configuration

### Connecting Real LLM Providers

Edit `.env`:

```env
SIMULATE_LLM=false
OPENAI_API_KEY=sk-your-openai-key
ANTHROPIC_API_KEY=sk-ant-your-anthropic-key
```

Provider configurations are managed in the `llm_providers` table.

### Customizing Plans

Edit the `plans` table to modify:
- Pricing
- Request limits
- Token limits
- Features

## 🧪 Testing

Run test scripts from the `/tests` directory:

```bash
# Test database connection
php tests/test_db_connection.php

# Test authentication
php tests/test_auth_login.php

# Test assistant creation
php tests/test_create_assistant.php

# Test chat proxy (simulated)
php tests/test_chat_proxy_stub.php

# Test usage tracking
php tests/test_usage_tracking.php

# Test knowledge search
php tests/test_knowledge_search_stub.php

# Test API key authentication
php tests/test_api_key_auth.php

# Test tenant isolation
php tests/test_tenant_isolation.php
```

## 📁 Project Structure

```
splash-llm/
├── app/
│   ├── controllers/      # Business logic controllers
│   ├── core/             # MVC framework core
│   ├── helpers/          # Helper classes
│   ├── models/           # Data models
│   └── views/            # HTML templates
├── config/               # Configuration files
├── public/               # Public web root
│   ├── assets/          # CSS, JS, images
│   └── index.php        # Entry point
├── storage/
│   ├── logs/            # Application logs
│   └── uploads/         # Uploaded files
├── tests/               # Test scripts
├── database.sql         # Database schema & seed data
├── .env.example         # Environment template
└── README.md           # This file
```

## 🔒 Security Considerations

- All passwords are hashed with `password_hash()`
- CSRF tokens on all forms
- PDO prepared statements (no SQL injection)
- Session security (httponly, secure flags)
- Tenant isolation in all queries
- Role-based access control
- Input validation on all user data
- Output escaping in views

## 🚀 Production Deployment

1. Set `APP_DEBUG=false` in `.env`
2. Set `HTTPS_ONLY=true` and configure SSL
3. Change all default passwords
4. Set proper file permissions
5. Enable PHP opcache
6. Configure log rotation
7. Set up database backups
8. Monitor error logs
9. Implement rate limiting at web server level
10. Use environment-specific API keys

## 🤝 Contributing

This is a complete SaaS platform template. Feel free to customize and extend:

- Add more LLM providers
- Implement vector database for knowledge
- Add real-time streaming responses
- Integrate payment processing
- Add email notifications
- Implement webhooks
- Add more analytics

## 📄 License

MIT License - feel free to use for commercial or personal projects.

## 🆘 Support

For issues or questions:
- Check logs in `/storage/logs/`
- Review test scripts
- Verify database schema
- Check PHP error logs

## 🎯 Roadmap

- [ ] Real vector embeddings for knowledge base
- [ ] Streaming responses
- [ ] Payment integration (Stripe)
- [ ] Email notifications
- [ ] Webhooks for events
- [ ] Advanced analytics dashboard
- [ ] Mobile-responsive improvements
- [ ] Docker deployment option
- [ ] Multi-language support

---

Built with ❤️ for the LLM SaaS community
