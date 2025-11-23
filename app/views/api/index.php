<h1>API Keys</h1>

<div class="page-actions">
    <a href="/api/create" class="btn btn-primary">Create New API Key</a>
</div>

<?php if (Session::has('_flash_new_api_key')): ?>
<div class="alert alert-success">
    <p><strong>New API Key created successfully! Copy it now - you won't be able to see it again:</strong></p>
    <code style="font-size: 14px;"><?php echo htmlspecialchars(Session::flash('new_api_key')); ?></code>
</div>
<?php endif; ?>

<?php if (!empty($apiKeys)): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Label</th>
            <th>API Key (partial)</th>
            <th>Status</th>
            <th>Rate Limit</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($apiKeys as $key): ?>
        <tr>
            <td><?php echo htmlspecialchars($key['label']); ?></td>
            <td><code><?php echo substr($key['api_key'], 0, 12); ?>...<?php echo substr($key['api_key'], -4); ?></code></td>
            <td><span class="badge badge-<?php echo $key['is_active'] ? 'active' : 'inactive'; ?>"><?php echo $key['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
            <td><?php echo $key['rate_limit_per_minute']; ?>/min</td>
            <td><?php echo date('M j, Y', strtotime($key['created_at'])); ?></td>
            <td>
                <?php if ($key['is_active']): ?>
                <form method="POST" action="/api/<?php echo $key['id']; ?>/revoke" style="display:inline;">
                    <?php echo CSRF::field(); ?>
                    <button type="submit" class="btn-link btn-danger" onclick="return confirm('Revoke this API key?')">Revoke</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No API keys found. <a href="/api/create">Create your first API key</a></p>
<?php endif; ?>

<div class="api-docs">
    <h2>API Documentation</h2>
    <h3>Chat Completion</h3>
    <pre><code>POST /api/v1/llm/chat
Headers: X-API-KEY: your_key_here
Body: {
  "assistant_slug": "support-bot",
  "messages": [
    {"role": "user", "content": "Hello"}
  ]
}</code></pre>

    <h3>Knowledge Query</h3>
    <pre><code>POST /api/v1/knowledge/query
Headers: X-API-KEY: your_key_here
Body: {
  "query": "search term",
  "limit": 5
}</code></pre>

    <h3>Usage Stats</h3>
    <pre><code>GET /api/v1/usage
Headers: X-API-KEY: your_key_here</code></pre>
</div>
