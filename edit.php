<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();

$errors        = [];
$courseCode    = $record['course_code'];
$title         = $record['title'];
$description   = $record['description'];
$altText       = $record['alt_text'];
$durationWeeks = $record['duration_weeks'];
$levelId       = $record['level_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseCode    = trim($_POST['course_code'] ?? '');
    $title         = trim($_POST['title'] ?? '');
    $description   = trim($_POST['description'] ?? '');
    $altText       = trim($_POST['alt_text'] ?? '');
    $durationWeeks = filter_var($_POST['duration_weeks'] ?? '', FILTER_VALIDATE_INT);
    $levelId       = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);

    if ($courseCode === '' || mb_strlen($courseCode) > 20) {
        $errors[] = 'Course code is required (max 20 characters).';
    }
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required (max 100 characters).';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if ($altText === '' || mb_strlen($altText) > 150) {
        $errors[] = 'Alt text is required (max 150 characters).';
    }
    if ($durationWeeks === false || $durationWeeks < 1 || $durationWeeks > 52) {
        $errors[] = 'Duration must be a whole number between 1 and 52 weeks.';
    }
    if ($levelId === false || $levelId < 1) {
        $errors[] = 'Please select a valid difficulty level.';
    }

    $maxSize   = 2 * 1024 * 1024;
    $allowed   = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime      = null;

    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[]  = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $upd = $pdo->prepare(
                'UPDATE courses
                 SET course_code = :course_code,
                     title = :title,
                     description = :description,
                     image_url = COALESCE(:image, image_url),
                     alt_text = :alt_text,
                     duration_weeks = :duration_weeks,
                     level_id = :level_id
                 WHERE course_id = :id'
            );
            $upd->execute([
                'course_code'    => $courseCode,
                'title'          => $title,
                'description'    => $description,
                'image'          => $imageFile,
                'alt_text'       => $altText,
                'duration_weeks' => $durationWeeks,
                'level_id'       => $levelId,
                'id'             => $id,
            ]);

            if ($imageFile !== null && !empty($record['image_url']) && !str_starts_with($record['image_url'], 'http')) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['image_url']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Module | Schooly</title>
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

<div style="max-width: 700px; margin: 25px auto; padding: 0 20px;">
    <section class="content-section">
        <h2>Edit Module</h2>

        <?php if ($errors): ?>
            <ul style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 12px 25px; border-radius: 6px; margin-bottom: 15px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 12px;">
            <label for="course_code"><strong>Course Code</strong></label>
            <input type="text" id="course_code" name="course_code" value="<?= htmlspecialchars($courseCode) ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">

            <label for="title"><strong>Module Title</strong></label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">

            <label for="level_id"><strong>Difficulty Level</strong></label>
            <select id="level_id" name="level_id" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <?php foreach ($levels as $lvl): ?>
                    <option value="<?= (int) $lvl['level_id'] ?>" <?= ((int)$levelId === (int)$lvl['level_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($lvl['level_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="duration_weeks"><strong>Duration (Weeks)</strong></label>
            <input type="number" id="duration_weeks" name="duration_weeks" value="<?= htmlspecialchars((string)$durationWeeks) ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">

            <label for="description"><strong>Description</strong></label>
            <textarea id="description" name="description" rows="4" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;"><?= htmlspecialchars($description) ?></textarea>

            <label for="file"><strong>Replace Image (JPG, PNG or WEBP, maximum 2 MB — leave blank to keep current)</strong></label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

            <label for="alt_text"><strong>Image Alt Text</strong></label>
            <input type="text" id="alt_text" name="alt_text" value="<?= htmlspecialchars($altText) ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">

            <button type="submit" class="btn-primary" style="border: none; cursor: pointer; align-self: flex-start;">Save changes</button>
        </form>
    </section>
</div>

<footer class="site-footer">
    <p class="copyright">&copy; 2026 Schooly Study Portal. All rights reserved.</p>
</footer>

</body>
</html>