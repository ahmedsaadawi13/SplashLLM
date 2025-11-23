<h1>Create New Assistant</h1>

<form method="POST" action="/assistants/create">
    <?php echo CSRF::field(); ?>

    <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" required>
    </div>

    <div class="form-group">
        <label for="slug">Slug * (lowercase, hyphens only)</label>
        <input type="text" id="slug" name="slug" pattern="[a-z0-9-]+" required>
        <small>Used in URLs: /chat/{slug}</small>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3"></textarea>
    </div>

    <div class="form-group">
        <label for="default_model_id">Default Model *</label>
        <select id="default_model_id" name="default_model_id" required>
            <option value="">Select a model</option>
            <?php foreach ($models as $model): ?>
            <option value="<?php echo $model['id']; ?>">
                <?php echo htmlspecialchars($model['provider_label'] . ' - ' . $model['display_name']); ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="temperature">Temperature</label>
            <input type="number" id="temperature" name="temperature" step="0.1" min="0" max="2" value="0.7">
        </div>

        <div class="form-group">
            <label for="top_p">Top P</label>
            <input type="number" id="top_p" name="top_p" step="0.1" min="0" max="1" value="1.0">
        </div>

        <div class="form-group">
            <label for="max_tokens">Max Tokens</label>
            <input type="number" id="max_tokens" name="max_tokens" value="1000">
        </div>
    </div>

    <div class="form-group">
        <label for="system_prompt">System Prompt</label>
        <textarea id="system_prompt" name="system_prompt" rows="6" placeholder="You are a helpful assistant..."></textarea>
    </div>

    <div class="form-group">
        <label for="visibility">Visibility</label>
        <select id="visibility" name="visibility">
            <option value="private">Private</option>
            <option value="internal">Internal</option>
            <option value="public_link">Public Link</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Create Assistant</button>
        <a href="/assistants" class="btn btn-secondary">Cancel</a>
    </div>
</form>
