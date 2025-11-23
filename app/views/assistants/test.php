<h1>Test Assistant: <?php echo htmlspecialchars($assistant['name']); ?></h1>

<div class="test-console">
    <div class="chat-messages" id="chatMessages"></div>

    <form id="testForm" class="test-form">
        <textarea id="userMessage" name="message" rows="3" placeholder="Type your test message..."></textarea>
        <button type="submit" class="btn btn-primary">Send</button>
    </form>
</div>

<script>
const form = document.getElementById('testForm');
const messagesDiv = document.getElementById('chatMessages');
const messageInput = document.getElementById('userMessage');

form.addEventListener('submit', async function(e) {
    e.preventDefault();

    const message = messageInput.value.trim();
    if (!message) return;

    addMessage('user', message);
    messageInput.value = '';

    try {
        const response = await fetch('/assistants/<?php echo $assistant['id']; ?>/test', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'message=' + encodeURIComponent(message) + '&csrf_token=' + encodeURIComponent('<?php echo CSRF::generate(); ?>')
        });

        const data = await response.json();

        if (data.status === 'success') {
            addMessage('assistant', data.data.reply);
        } else {
            addMessage('system', 'Error: ' + data.message);
        }
    } catch (error) {
        addMessage('system', 'Network error: ' + error.message);
    }
});

function addMessage(role, content) {
    const msgDiv = document.createElement('div');
    msgDiv.className = 'chat-message chat-message-' + role;
    msgDiv.innerHTML = '<strong>' + role + ':</strong> ' + escapeHtml(content);
    messagesDiv.appendChild(msgDiv);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
