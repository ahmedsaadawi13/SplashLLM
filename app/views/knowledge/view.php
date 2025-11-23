<h1>Knowledge Source: <?php echo htmlspecialchars($source['name']); ?></h1>

<div class="info-box">
    <p><strong>Type:</strong> <?php echo htmlspecialchars($source['source_type']); ?></p>
    <p><strong>Status:</strong> <span class="badge badge-<?php echo $source['status']; ?>"><?php echo $source['status']; ?></span></p>
    <p><strong>Created:</strong> <?php echo date('M j, Y H:i', strtotime($source['created_at'])); ?></p>
</div>

<h2>Content Chunks (<?php echo count($chunks); ?>)</h2>

<?php if (!empty($chunks)): ?>
<div class="chunks-list">
    <?php foreach ($chunks as $index => $chunk): ?>
    <div class="chunk-item">
        <h4>Chunk #<?php echo $index + 1; ?></h4>
        <p><?php echo nl2br(htmlspecialchars(substr($chunk['content_text'], 0, 300))); ?><?php echo strlen($chunk['content_text']) > 300 ? '...' : ''; ?></p>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<p>No chunks found.</p>
<?php endif; ?>

<div class="form-actions">
    <a href="/knowledge" class="btn btn-secondary">Back to Knowledge Sources</a>
</div>
