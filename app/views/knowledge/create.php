<h1>Create Knowledge Source</h1>

<form method="POST" action="/knowledge/create">
    <?php echo CSRF::field(); ?>

    <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" required>
    </div>

    <div class="form-group">
        <label for="source_type">Source Type</label>
        <select id="source_type" name="source_type">
            <option value="manual_text">Manual Text</option>
            <option value="file">File Upload</option>
            <option value="url">URL</option>
        </select>
    </div>

    <div class="form-group">
        <label for="content">Content *</label>
        <textarea id="content" name="content" rows="15" required placeholder="Paste your knowledge content here..."></textarea>
        <small>Content will be automatically split into chunks for efficient retrieval.</small>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Create Knowledge Source</button>
        <a href="/knowledge" class="btn btn-secondary">Cancel</a>
    </div>
</form>
