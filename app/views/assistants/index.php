<h1>Assistants</h1>

<div class="page-actions">
    <a href="/assistants/create" class="btn btn-primary">Create New Assistant</a>
</div>

<?php if (!empty($assistants)): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Slug</th>
            <th>Description</th>
            <th>Visibility</th>
            <th>Status</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($assistants as $assistant): ?>
        <tr>
            <td><?php echo htmlspecialchars($assistant['name']); ?></td>
            <td><code><?php echo htmlspecialchars($assistant['slug']); ?></code></td>
            <td><?php echo htmlspecialchars(substr($assistant['description'], 0, 50)); ?></td>
            <td><span class="badge"><?php echo $assistant['visibility']; ?></span></td>
            <td><span class="badge badge-<?php echo $assistant['status']; ?>"><?php echo $assistant['status']; ?></span></td>
            <td><?php echo date('M j, Y', strtotime($assistant['created_at'])); ?></td>
            <td>
                <a href="/assistants/<?php echo $assistant['id']; ?>/edit">Edit</a> |
                <a href="/assistants/<?php echo $assistant['id']; ?>/test">Test</a> |
                <a href="/chat/<?php echo $assistant['slug']; ?>" target="_blank">Chat</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No assistants found. <a href="/assistants/create">Create your first assistant</a></p>
<?php endif; ?>
