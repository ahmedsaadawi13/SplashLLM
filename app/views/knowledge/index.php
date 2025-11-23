<h1>Knowledge Sources</h1>

<div class="page-actions">
    <a href="/knowledge/create" class="btn btn-primary">Create Knowledge Source</a>
</div>

<?php if (!empty($sources)): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Type</th>
            <th>Status</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($sources as $source): ?>
        <tr>
            <td><?php echo htmlspecialchars($source['name']); ?></td>
            <td><span class="badge"><?php echo $source['source_type']; ?></span></td>
            <td><span class="badge badge-<?php echo $source['status']; ?>"><?php echo $source['status']; ?></span></td>
            <td><?php echo date('M j, Y', strtotime($source['created_at'])); ?></td>
            <td>
                <a href="/knowledge/<?php echo $source['id']; ?>">View</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No knowledge sources found. <a href="/knowledge/create">Create your first knowledge source</a></p>
<?php endif; ?>
