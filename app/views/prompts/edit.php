<h1>Edit Prompt Template: <?php echo htmlspecialchars($template['name']); ?></h1>

<form method="POST" action="/prompts/<?php echo $template['id']; ?>/edit">
    <?php echo CSRF::field(); ?>

    <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($template['name']); ?>" required>
    </div>

    <div class="form-group">
        <label for="category">Category *</label>
        <select id="category" name="category" required>
            <option value="general" <?php echo $template['category'] == 'general' ? 'selected' : ''; ?>>General</option>
            <option value="marketing" <?php echo $template['category'] == 'marketing' ? 'selected' : ''; ?>>Marketing</option>
            <option value="coding" <?php echo $template['category'] == 'coding' ? 'selected' : ''; ?>>Coding</option>
            <option value="support" <?php echo $template['category'] == 'support' ? 'selected' : ''; ?>>Support</option>
            <option value="analytics" <?php echo $template['category'] == 'analytics' ? 'selected' : ''; ?>>Analytics</option>
            <option value="custom" <?php echo $template['category'] == 'custom' ? 'selected' : ''; ?>>Custom</option>
        </select>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="2"><?php echo htmlspecialchars($template['description']); ?></textarea>
    </div>

    <div class="form-group">
        <label for="template_text">Template Text *</label>
        <textarea id="template_text" name="template_text" rows="10" required><?php echo htmlspecialchars($template['template_text']); ?></textarea>
    </div>

    <div class="form-group">
        <label>
            <input type="checkbox" name="is_system_prompt" value="1" <?php echo $template['is_system_prompt'] ? 'checked' : ''; ?>>
            Use as System Prompt template
        </label>
    </div>

    <div class="form-group">
        <label>
            <input type="checkbox" name="create_version" value="1">
            Create new version on save
        </label>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Template</button>
        <a href="/prompts" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<h2>Version History</h2>
<?php if (!empty($versions)): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Version</th>
            <th>Created</th>
            <th>Created By</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($versions as $version): ?>
        <tr>
            <td>v<?php echo $version['version_number']; ?></td>
            <td><?php echo date('M j, Y H:i', strtotime($version['created_at'])); ?></td>
            <td>User #<?php echo $version['created_by_user_id']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No version history available.</p>
<?php endif; ?>
