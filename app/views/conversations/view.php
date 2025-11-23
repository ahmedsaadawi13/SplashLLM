<h1>Conversation</h1>

<div class="info-box">
    <p><strong>Title:</strong> <?php echo htmlspecialchars($conversation['title']); ?></p>
    <p><strong>Assistant:</strong> <?php echo htmlspecialchars($assistant['name'] ?? 'N/A'); ?></p>
    <p><strong>Status:</strong> <span class="badge badge-<?php echo $conversation['status']; ?>"><?php echo $conversation['status']; ?></span></p>
    <p><strong>Started:</strong> <?php echo date('M j, Y H:i', strtotime($conversation['created_at'])); ?></p>
</div>

<h2>Messages</h2>

<div class="conversation-messages">
    <?php foreach ($messages as $message): ?>
    <div class="message message-<?php echo $message['role']; ?>">
        <div class="message-header">
            <strong><?php echo ucfirst($message['role']); ?></strong>
            <span class="message-time"><?php echo date('H:i', strtotime($message['created_at'])); ?></span>
        </div>
        <div class="message-content">
            <?php echo nl2br(htmlspecialchars($message['content'])); ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="form-actions">
    <a href="/conversations" class="btn btn-secondary">Back to Conversations</a>
    <?php if ($conversation['status'] !== 'closed'): ?>
    <form method="POST" action="/conversations/<?php echo $conversation['id']; ?>/close" style="display:inline;">
        <?php echo CSRF::field(); ?>
        <button type="submit" class="btn btn-warning">Close Conversation</button>
    </form>
    <?php endif; ?>
</div>
