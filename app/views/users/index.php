<h1>Users</h1>

<div class="page-actions">
    <a href="/users/create" class="btn btn-primary">Create New User</a>
</div>

<?php if (!empty($users)): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo htmlspecialchars($user['name']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><span class="badge"><?php echo $user['role']; ?></span></td>
            <td><span class="badge badge-<?php echo $user['status']; ?>"><?php echo $user['status']; ?></span></td>
            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
            <td><a href="/users/<?php echo $user['id']; ?>/edit">Edit</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No users found.</p>
<?php endif; ?>
