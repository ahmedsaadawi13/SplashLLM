<h1>Create API Key</h1>

<form method="POST" action="/api/create">
    <?php echo CSRF::field(); ?>

    <div class="form-group">
        <label for="label">Label *</label>
        <input type="text" id="label" name="label" required placeholder="e.g., Production API, Mobile App">
    </div>

    <div class="form-group">
        <label for="rate_limit_per_minute">Rate Limit (requests per minute)</label>
        <input type="number" id="rate_limit_per_minute" name="rate_limit_per_minute" value="60" min="1">
    </div>

    <div class="form-group">
        <label for="allowed_origins">Allowed Origins (one per line, optional)</label>
        <textarea id="allowed_origins" name="allowed_origins" rows="4" placeholder="https://example.com&#10;https://app.example.com"></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Create API Key</button>
        <a href="/api" class="btn btn-secondary">Cancel</a>
    </div>
</form>
