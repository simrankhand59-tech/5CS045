<?php
require 'session_config.php';
require 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Schooly</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div>
        <h1>Schooly</h1>
        <p>Study Portal</p>
    </div>
    <nav class="main-nav" aria-label="Primary Navigation">
        <ul>
            <li><a href="index.php">Modules</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        </ul>
    </nav>
</header>

<div style="max-width: 500px; margin: 40px auto; padding: 0 20px;">
    <section class="content-section">
        <h2>Login</h2>

        <?php if ($error): ?>
            <p style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 10px 15px; border-radius: 6px; margin-bottom: 15px;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="post" style="display: flex; flex-direction: column; gap: 12px;">
            <input type="text" name="username" placeholder="Username" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            <input type="password" name="password" placeholder="Password" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            <button type="submit" class="btn-primary" style="border: none; cursor: pointer; align-self: flex-start;">Login</button>
        </form>

        <p style="margin-top: 15px;">No account yet? <a href="register.php" class="card-link">Register here</a></p>
    </section>
</div>

<footer class="site-footer">
    <p class="copyright">&copy; 2026 Schooly Study Portal. All rights reserved.</p>
</footer>

</body>
</html>