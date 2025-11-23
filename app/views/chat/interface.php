<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($assistant['name']); ?> - SplashLLM</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .chat-container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .chat-header { border-bottom: 1px solid #ddd; padding-bottom: 15px; margin-bottom: 20px; }
        .chat-messages { height: 500px; overflow-y: auto; border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 4px; background: #f9f9f9; }
        .chat-message { margin-bottom: 15px; padding: 10px; border-radius: 4px; }
        .chat-message-user { background: #e3f2fd; text-align: right; }
        .chat-message-assistant { background: #fff; border: 1px solid #e0e0e0; }
        .chat-input-form { display: flex; gap: 10px; }
        .chat-input-form textarea { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; resize: vertical; }
        .chat-input-form button { padding: 10px 20px; }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <h1><?php echo htmlspecialchars($assistant['name']); ?></h1>
            <p><?php echo htmlspecialchars($assistant['description']); ?></p>
        </div>

        <div class="chat-messages" id="chatMessages">
            <div class="chat-message chat-message-assistant">
                <strong>Assistant:</strong> Hello! How can I help you today?
            </div>
        </div>

        <form id="chatForm" class="chat-input-form">
            <textarea id="userMessage" rows="2" placeholder="Type your message..." required></textarea>
            <button type="submit" class="btn btn-primary">Send</button>
        </form>
    </div>

    <script>
        const chatForm = document.getElementById('chatForm');
        const messagesDiv = document.getElementById('chatMessages');
        const messageInput = document.getElementById('userMessage');
        let conversationId = null;

        chatForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const message = messageInput.value.trim();
            if (!message) return;

            addMessage('user', message);
            messageInput.value = '';

            const sendButton = chatForm.querySelector('button');
            sendButton.disabled = true;
            sendButton.textContent = 'Sending...';

            try {
                const response = await fetch('/chat/<?php echo $assistant['slug']; ?>/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        message: message,
                        conversation_id: conversationId
                    })
                });

                const data = await response.json();

                if (data.status === 'success') {
                    addMessage('assistant', data.data.reply);
                    if (data.data.conversation_id && !conversationId) {
                        conversationId = data.data.conversation_id;
                    }
                } else {
                    addMessage('system', 'Error: ' + data.message);
                }
            } catch (error) {
                addMessage('system', 'Network error: ' + error.message);
            } finally {
                sendButton.disabled = false;
                sendButton.textContent = 'Send';
            }
        });

        function addMessage(role, content) {
            const msgDiv = document.createElement('div');
            msgDiv.className = 'chat-message chat-message-' + role;

            const roleLabel = role === 'user' ? 'You' : (role === 'assistant' ? 'Assistant' : 'System');
            msgDiv.innerHTML = '<strong>' + roleLabel + ':</strong> ' + escapeHtml(content);

            messagesDiv.appendChild(msgDiv);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                chatForm.dispatchEvent(new Event('submit'));
            }
        });
    </script>
</body>
</html>
