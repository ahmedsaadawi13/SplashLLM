<h1>Prompt Templates</h1>

<div class="page-actions">
    <a href="/prompts/create" class="btn btn-primary">Create New Template</a>
</div>

<?php if (!empty($templates)): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Type</th>
            <th>Versions</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($templates as $template): ?>
        <tr>
            <td><?php echo htmlspecialchars($template['name']); ?></td>
            <td><span class="badge"><?php echo htmlspecialchars($template['category']); ?></span></td>
            <td><?php echo $template['is_system_prompt'] ? 'System' : 'User'; ?></td>
            <td><?php echo $template['version_count'] ?? 0; ?></td>
            <td><?php echo date('M j, Y', strtotime($template['created_at'])); ?></td>
            <td>
                <a href="/prompts/<?php echo $template['id']; ?>/edit">Edit</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No prompt templates found. <a href="/prompts/create">Create your first template</a></p>
<?php endif; ?>
