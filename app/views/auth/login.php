<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SplashLLM</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <h1>SplashLLM</h1>
            <h2>Login to your account</h2>

            <?php if (Session::has('_flash_error')): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars(Session::flash('error')); ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="/auth/login">
                <?php echo CSRF::field(); ?>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
