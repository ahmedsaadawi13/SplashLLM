<h1>Create New User</h1>

<form method="POST" action="/users/create">
    <?php echo CSRF::field(); ?>

    <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" required>
    </div>

    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
        <label for="password">Password *</label>
        <input type="password" id="password" name="password" required minlength="8">
    </div>

    <div class="form-group">
        <label for="role">Role *</label>
        <select id="role" name="role" required>
            <option value="tenant_admin">Tenant Admin</option>
            <option value="developer" selected>Developer</option>
            <option value="analyst">Analyst</option>
            <option value="end_user">End User</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Create User</button>
        <a href="/users" class="btn btn-secondary">Cancel</a>
    </div>
</form>
