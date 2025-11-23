<h1>Conversations</h1>

<?php if (!empty($conversations)): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Title</th>
            <th>Assistant</th>
            <th>Status</th>
            <th>Started</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($conversations as $conversation): ?>
        <tr>
            <td><?php echo htmlspecialchars(substr($conversation['title'], 0, 60)); ?></td>
            <td><?php echo htmlspecialchars($conversation['assistant_name'] ?? 'N/A'); ?></td>
            <td><span class="badge badge-<?php echo $conversation['status']; ?>"><?php echo $conversation['status']; ?></span></td>
            <td><?php echo date('M j, Y H:i', strtotime($conversation['created_at'])); ?></td>
            <td><a href="/conversations/<?php echo $conversation['id']; ?>">View</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php echo $paginator->render('/conversations'); ?>

<?php else: ?>
<p>No conversations found.</p>
<?php endif; ?>
