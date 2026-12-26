<?php
require 'session_config.php';
require 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // Check if username is already taken
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // Store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Schooly</title>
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
        <h2>Register Account</h2>

        <?php if ($error): ?>
            <p style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 10px 15px; border-radius: 6px; margin-bottom: 15px;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="post" style="display: flex; flex-direction: column; gap: 12px;">
            <input type="text" name="username" placeholder="Username" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            <input type="password" name="password" placeholder="Password" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            <button type="submit" class="btn-primary" style="border: none; cursor: pointer; align-self: flex-start;">Register</button>
        </form>

        <p style="margin-top: 15px;">Already have an account? <a href="login.php" class="card-link">Login here</a></p>
    </section>
</div>

<footer class="site-footer">
    <p class="copyright">&copy; 2026 Schooly Study Portal. All rights reserved.</p>
</footer>

</body>
</html>