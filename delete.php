<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, course_code, title, image_url FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['image_url']) && !str_starts_with($record['image_url'], 'http')) {
            $path = __DIR__ . '/uploads/' . basename($record['image_url']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This module cannot be deleted because study resources are still linked to it.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Module | Schooly</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div>
        <h1>Schooly</h1>
        <p>Study Portal</p>
    </div>
    <nav class="main-nav">
        <ul>
            <li><a href="index.php">&larr; Back to Modules</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<div style="max-width: 600px; margin: 25px auto; padding: 0 20px;">
    <section class="content-section">
        <h2>Delete Module</h2>

        <?php if ($error): ?>
            <p style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 10px 15px; border-radius: 6px; margin-bottom: 15px;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete <strong><?= htmlspecialchars($record['course_code'] . ' - ' . $record['title']) ?></strong>?</p>

        <form method="post" style="margin-top: 20px; display: flex; gap: 15px; align-items: center;">
            <button type="submit" class="btn-primary" style="margin-top: 0; background-color: #dc2626; color: white; border: none; cursor: pointer;">Yes, delete</button>
            <a href="index.php" class="card-link" style="margin-top: 0;">Cancel</a>
        </form>
    </section>
</div>

<footer class="site-footer">
    <p class="copyright">&copy; 2026 Schooly Study Portal. All rights reserved.</p>
</footer>

</body>
</html>