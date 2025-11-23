<h1>Create Prompt Template</h1>

<form method="POST" action="/prompts/create">
    <?php echo CSRF::field(); ?>

    <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" required>
    </div>

    <div class="form-group">
        <label for="category">Category *</label>
        <select id="category" name="category" required>
            <option value="general">General</option>
            <option value="marketing">Marketing</option>
            <option value="coding">Coding</option>
            <option value="support">Support</option>
            <option value="analytics">Analytics</option>
            <option value="custom">Custom</option>
        </select>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="2"></textarea>
    </div>

    <div class="form-group">
        <label for="template_text">Template Text * (use {{variable_name}} for variables)</label>
        <textarea id="template_text" name="template_text" rows="10" required placeholder="You are a {{role}}. Help with {{task}}."></textarea>
        <small>Variables will be extracted automatically. Use {{variable_name}} syntax.</small>
    </div>

    <div class="form-group">
        <label>
            <input type="checkbox" name="is_system_prompt" value="1">
            Use as System Prompt template
        </label>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Create Template</button>
        <a href="/prompts" class="btn btn-secondary">Cancel</a>
    </div>
</form>
