<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?> | <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_ROOT ?>css/style.css">
    <style>
        .login-page { display: flex; align-items: center; justify-content: center; height: 100vh; background: #F8FAFC; }
        .login-box { width: 100%; max-width: 400px; padding: 2rem; background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); text-align: center; }
        .login-box h2 { margin-bottom: 2rem; }
        .error-msg { color: red; margin-bottom: 1rem; }
    </style>
</head>
<body class="login-page">
    <div class="login-box">
        <h2>Admin Login</h2>
        <?php if (isset($data['error'])): ?>
            <div class="error-msg"><?= $data['error'] ?></div>
        <?php endif; ?>
        <form action="<?= URL_ROOT ?>admin/login" method="POST" class="contact-form" style="text-align: left;">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-input" required placeholder="Enter your email">
            </div>
            <div class="form-group" style="margin-top: 1rem;">
                <label>Password</label>
                <input type="password" name="password" class="form-input" required placeholder="Enter your password">
            </div>
            <button type="submit" class="btn btn-primary w-100" style="margin-top: 2rem;">Log In</button>
        </form>
    </div>
</body>
</html>
