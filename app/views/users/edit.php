<h1>Edit User: <?php echo htmlspecialchars($user['name']); ?></h1>

<form method="POST" action="/users/<?php echo $user['id']; ?>/edit">
    <?php echo CSRF::field(); ?>

    <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <p><?php echo htmlspecialchars($user['email']); ?></p>
        <small>Email cannot be changed</small>
    </div>

    <div class="form-group">
        <label for="password">New Password (leave blank to keep current)</label>
        <input type="password" id="password" name="password" minlength="8">
    </div>

    <div class="form-group">
        <label for="role">Role *</label>
        <select id="role" name="role" required>
            <option value="tenant_admin" <?php echo $user['role'] == 'tenant_admin' ? 'selected' : ''; ?>>Tenant Admin</option>
            <option value="developer" <?php echo $user['role'] == 'developer' ? 'selected' : ''; ?>>Developer</option>
            <option value="analyst" <?php echo $user['role'] == 'analyst' ? 'selected' : ''; ?>>Analyst</option>
            <option value="end_user" <?php echo $user['role'] == 'end_user' ? 'selected' : ''; ?>>End User</option>
        </select>
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update User</button>
        <a href="/users" class="btn btn-secondary">Cancel</a>
    </div>
</form>
