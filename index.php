<?php
require __DIR__ . '/connect.php';

$search  = trim($_GET['q'] ?? '');$filter  = trim($_GET['filter'] ?? '');$page    = max(1, (int) ($_GET['page'] ?? 1));$perPage = 3; // Set to 3 so you can test Page 2 with 4 courses (or change to 10)

$where  = [];$params = [];

if ($search !== '') {$where[] = '(c.title LIKE :search OR c.course_code LIKE :search)';
    $params['search'] = '\%' .$search . '%';
}

if ($filter !== '') {$where[] = 'c.level_id = :filter';
    $params['filter'] =$filter;
}

$whereSql =$where ? ' WHERE ' . implode(' AND ', $where) : '';$fromSql  = ' FROM courses c INNER JOIN levels l ON c.level_id = l.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' .$fromSql . $whereSql);$count->execute($params);$totalRecords = (int) $count->fetchColumn();$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);$offset       = ($page - 1) *$perPage;

$sql = 'SELECT c.course_id, c.course_code, c.title, c.description, c.image_url, c.alt_text, c.duration_weeks, c.is_featured, l.level_name'
     . $fromSql .$whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as$key => $value) {$stmt->bindValue(':' . $key,$value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);$stmt->execute();
$courses =$stmt->fetchAll();

$levels =$pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schooly | Study Portal</title>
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
            <li><a href="add.php">+ Add Module</a></li>
            <li><a href="#multimedia">Lectures</a></li>
            <li><a href="#guides">Study Guides</a></li>
            <li><a href="#notices">Notices</a></li>
        </ul>
    </nav>
</header>

<div class="layout-container">
    <main>
        <section class="hero-section">
            <h2>Welcome to Your Schooly</h2>
            <p>Access curated lecture notes, recorded coding workshops, audio summaries, and reference materials designed to help you in your semester modules.</p>
            <a href="#modules" class="btn-primary">Explore Modules</a>
            <a href="add.php" class="btn-primary" style="margin-left: 10px; background-color: #ffffff; color: #1e3a8a;">+ Add Module</a>
        </section>

        <section id="modules" class="content-section">
            <h2>Core Semester Modules</h2>

            <!-- Search & Filter Bar -->
            <form method="get" action="index.php" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; align-items: center;">
                <input type="search" name="q" placeholder="Search module title or code..." value="<?= htmlspecialchars($search) ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; flex: 1; min-width: 180px;">

                <select name="filter" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px;">
                    <option value="">All Levels</option>
                    <?php foreach ($levels as$lvl): ?>
                        <option value="<?= (int) $lvl['level_id'] ?>" <?= ($filter !== '' && (int) $filter === (int)$lvl['level_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lvl['level_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn-primary" style="margin-top: 0; border: none; cursor: pointer;">Search</button>
                <a href="index.php" class="card-link" style="margin-top: 0;">Reset</a>
            </form>

            <?php if (!$courses): ?>
                <p>No records found.</p>
            <?php else: ?>
                <div class="card-grid">
                    <?php foreach ($courses as$course): ?>
                        <article class="card <?= !empty($course['is_featured']) ? 'featured-card' : '' ?>">
                            <?php if (!empty($course['image_url'])): ?>
                                <?php
                                    $imgSrc = str_starts_with($course['image_url'], 'http')
                                        ? $course['image_url']
                                        : 'uploads/' . rawurlencode($course['image_url']);
                                ?>
                                <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($course['alt_text'] ?? $course['title']) ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <span class="badge"><?= htmlspecialchars($course['course_code']) ?></span>
                                <span class="badge"><?= htmlspecialchars($course['level_name']) ?> &bull; <?= (int)$course['duration_weeks'] ?> weeks</span>
                                <h3><?= htmlspecialchars($course['title']) ?></h3>
                                <p><?= htmlspecialchars($course['description']) ?></p>
                                <div style="display: flex; gap: 15px; margin-top: 8px;">
                                    <a href="edit.php?id=<?= (int) $course['course_id'] ?>" class="card-link">Edit</a>
                                    <a href="delete.php?id=<?= (int) $course['course_id'] ?>" class="card-link" style="color: #dc2626;">Delete</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <div style="margin-top: 20px; display: flex; gap: 8px;">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php
                            $linkParams = ['page' =>$i];
                            if ($search !== '') {
                                $linkParams['q'] =$search;
                            }
                            if ($filter !== '') {
                                $linkParams['filter'] =$filter;
                            }
                            $url = 'index.php?' . http_build_query($linkParams);
                        ?>
                        <a href="<?= htmlspecialchars($url) ?>" style="padding: 6px 12px; border-radius: 4px; text-decoration: none; border: 1px solid #2563eb; <?= ($i ===$page) ? 'background-color: #2563eb; color: #fff; font-weight: bold;' : 'color: #2563eb;' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </section>

        <section id="multimedia" class="content-section">
            <h2>Recorded Lectures &amp; Audio Summaries</h2>
            <div class="media-flex-group">
                <div class="media-box">
                    <h3>Git Commit &amp; Push Workflow</h3>
                    <video controls preload="metadata" poster="https://images.unsplash.com/photo-1618401471353-b98afee0b2eb?auto=format&fit=crop&w=800&q=80">
                        <source src="https://upload.wikimedia.org/wikipedia/commons/a/a3/How_to_git_commit_and_push_%28to_GitHub%29.webm" type="video/webm">
                    </video>
                </div>
                <div class="media-box">
                    <h3>Why Study Computing?</h3>
                    <audio controls>
                        <source src="Why is an Information Technology degree so valuab.mp3" type="audio/mpeg">
                    </audio>
                </div>
            </div>
        </section>
    </main>

    <aside class="sidebar" id="notices">
        <div class="sidebar-widget">
            <h3>Academic Announcements</h3>
            <ul class="notice-list">
                <li>
                    <strong>Library Extended Hours</strong><br>
                    The Learning Resource Center is open until 9:00 PM on weekdays for group project work.
                </li>
                
            </ul>
        </div>

        <div class="sidebar-widget" id="guides">
            <h3>Quick External Links</h3>
            <ul class="quick-links">
                <li><a href="https://www.w3schools.com/html/" target="_blank" rel="noopener">W3Schools Html Tutorial</a></li>
                <li><a href="https://www.w3schools.com/css/" target="_blank" rel="noopener">W3Schools CSS Tutorial</a></li>
            </ul>
        </div>
    </aside>
</div>

<footer class="site-footer">
    <div class="footer-grid">
        <div>
            <h3>Schooly</h3>
            <p>Student Learning Resource Platform for Semester 3 Modules.</p>
        </div>
        <div>
            <h4>Navigation</h4>
            <ul>
                <li><a href="index.php">Modules</a></li>
                <li><a href="add.php">Add Module</a></li>
            </ul>
        </div>
        <div>
            <h4>Course Info</h4>
            <p>5CS045 Full Stack Web Development</p>
        </div>
    </div>
    <p class="copyright">&copy; 2026 Schooly Study Portal. All rights reserved.</p>
</footer>

</body>
</html>