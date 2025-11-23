<h1>Edit Assistant: <?php echo htmlspecialchars($assistant['name']); ?></h1>

<div class="tabs">
    <button class="tab-btn active" data-tab="settings">Settings</button>
    <button class="tab-btn" data-tab="tools">Tools</button>
    <button class="tab-btn" data-tab="knowledge">Knowledge</button>
</div>

<div class="tab-content active" id="settings">
    <form method="POST" action="/assistants/<?php echo $assistant['id']; ?>/edit">
        <?php echo CSRF::field(); ?>

        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($assistant['name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Slug</label>
            <p><code><?php echo htmlspecialchars($assistant['slug']); ?></code></p>
            <small>Slug cannot be changed after creation</small>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars($assistant['description']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="default_model_id">Default Model *</label>
            <select id="default_model_id" name="default_model_id" required>
                <?php foreach ($models as $model): ?>
                <option value="<?php echo $model['id']; ?>" <?php echo $model['id'] == $assistant['default_model_id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($model['provider_label'] . ' - ' . $model['display_name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="temperature">Temperature</label>
                <input type="number" id="temperature" name="temperature" step="0.1" min="0" max="2" value="<?php echo $assistant['temperature']; ?>">
            </div>

            <div class="form-group">
                <label for="top_p">Top P</label>
                <input type="number" id="top_p" name="top_p" step="0.1" min="0" max="1" value="<?php echo $assistant['top_p']; ?>">
            </div>

            <div class="form-group">
                <label for="max_tokens">Max Tokens</label>
                <input type="number" id="max_tokens" name="max_tokens" value="<?php echo $assistant['max_tokens']; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="system_prompt">System Prompt</label>
            <textarea id="system_prompt" name="system_prompt" rows="8"><?php echo htmlspecialchars($assistant['system_prompt']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="visibility">Visibility</label>
            <select id="visibility" name="visibility">
                <option value="private" <?php echo $assistant['visibility'] == 'private' ? 'selected' : ''; ?>>Private</option>
                <option value="internal" <?php echo $assistant['visibility'] == 'internal' ? 'selected' : ''; ?>>Internal</option>
                <option value="public_link" <?php echo $assistant['visibility'] == 'public_link' ? 'selected' : ''; ?>>Public Link</option>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="active" <?php echo $assistant['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="archived" <?php echo $assistant['status'] == 'archived' ? 'selected' : ''; ?>>Archived</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Assistant</button>
            <a href="/assistants" class="btn btn-secondary">Cancel</a>
            <a href="/assistants/<?php echo $assistant['id']; ?>/test" class="btn btn-info">Test</a>
        </div>
    </form>
</div>

<div class="tab-content" id="tools">
    <h3>Assistant Tools</h3>
    <p>Tools configuration (webhook URLs, internal functions, knowledge search)</p>
    <?php if (!empty($tools)): ?>
    <ul>
        <?php foreach ($tools as $tool): ?>
        <li><?php echo htmlspecialchars($tool['name']); ?> (<?php echo $tool['tool_type']; ?>)</li>
        <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <p>No tools configured yet.</p>
    <?php endif; ?>
</div>

<div class="tab-content" id="knowledge">
    <h3>Attached Knowledge Sources</h3>
    <?php if (!empty($attachedKnowledge)): ?>
    <ul>
        <?php foreach ($attachedKnowledge as $source): ?>
        <li><?php echo htmlspecialchars($source['name']); ?></li>
        <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <p>No knowledge sources attached.</p>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const tabName = this.dataset.tab;
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        document.getElementById(tabName).classList.add('active');
    });
});
</script>
