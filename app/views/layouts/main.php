<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SplashLLM - LLM SaaS Platform</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <?php if (Auth::check()): ?>
    <nav class="main-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="/dashboard">SplashLLM</a>
            </div>
            <ul class="nav-menu">
                <li><a href="/dashboard">Dashboard</a></li>
                <?php if (Auth::hasRole(['tenant_admin', 'developer'])): ?>
                <li><a href="/assistants">Assistants</a></li>
                <li><a href="/prompts">Prompts</a></li>
                <li><a href="/knowledge">Knowledge</a></li>
                <?php endif; ?>
                <li><a href="/conversations">Conversations</a></li>
                <?php if (Auth::hasRole(['tenant_admin', 'developer'])): ?>
                <li><a href="/api">API Keys</a></li>
                <?php endif; ?>
                <li><a href="/billing">Billing</a></li>
                <?php if (Auth::isRole('tenant_admin')): ?>
                <li><a href="/users">Users</a></li>
                <?php endif; ?>
            </ul>
            <div class="nav-user">
                <span><?php echo htmlspecialchars(Auth::user()['name']); ?></span>
                <a href="/auth/logout" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>
    <?php endif; ?>

    <div class="container">
        <?php if (Session::has('_flash_success')): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars(Session::flash('success')); ?>
        </div>
        <?php endif; ?>

        <?php if (Session::has('_flash_error')): ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars(Session::flash('error')); ?>
        </div>
        <?php endif; ?>

        <?php echo $content; ?>
    </div>

    <script src="/assets/js/app.js"></script>
</body>
</html>
