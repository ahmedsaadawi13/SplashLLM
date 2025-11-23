<h1>Dashboard</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Assistants</h3>
        <p class="stat-number"><?php echo $totalAssistants; ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Conversations</h3>
        <p class="stat-number"><?php echo $totalConversations; ?></p>
    </div>
    <div class="stat-card">
        <h3>Requests This Month</h3>
        <p class="stat-number"><?php echo $requestsThisMonth; ?></p>
    </div>
    <div class="stat-card">
        <h3>Tokens This Month</h3>
        <p class="stat-number"><?php echo number_format($tokensThisMonth); ?></p>
    </div>
</div>

<div class="dashboard-section">
    <h2>Recent Assistants</h2>
    <?php if (!empty($recentAssistants)): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentAssistants as $assistant): ?>
            <tr>
                <td><?php echo htmlspecialchars($assistant['name']); ?></td>
                <td><?php echo htmlspecialchars($assistant['slug']); ?></td>
                <td><span class="badge badge-<?php echo $assistant['status']; ?>"><?php echo $assistant['status']; ?></span></td>
                <td><?php echo date('M j, Y', strtotime($assistant['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>No assistants yet. <a href="/assistants/create">Create your first assistant</a></p>
    <?php endif; ?>
</div>

<div class="dashboard-section">
    <h2>Recent Conversations</h2>
    <?php if (!empty($recentConversations)): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Assistant</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentConversations as $conversation): ?>
            <tr>
                <td><?php echo htmlspecialchars(substr($conversation['title'], 0, 50)); ?></td>
                <td><?php echo htmlspecialchars($conversation['assistant_name'] ?? 'N/A'); ?></td>
                <td><span class="badge badge-<?php echo $conversation['status']; ?>"><?php echo $conversation['status']; ?></span></td>
                <td><?php echo date('M j, Y H:i', strtotime($conversation['created_at'])); ?></td>
                <td><a href="/conversations/<?php echo $conversation['id']; ?>">View</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>No conversations yet.</p>
    <?php endif; ?>
</div>
