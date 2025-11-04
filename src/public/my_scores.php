<?php
require __DIR__ . '/../app/session.php';
require_login();
$pdo = require __DIR__ . '/../app/db.php';

$stmt = $pdo->prepare("SELECT a.*, q.title FROM attempts a JOIN quizzes q ON q.id = a.quiz_id WHERE a.user_id = ? ORDER BY a.finished_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$attempts = $stmt->fetchAll();

include __DIR__ . '/../templates/header.php';
?>
<h2>Meine Versuche</h2>
<?php if (empty($attempts)): ?>
    <p>Keine Versuche gefunden.</p>
<?php else: ?>
    <ul>
        <?php foreach ($attempts as $a): ?>
            <li><?= e($a['title']) ?> — Score: <?= e($a['score']) ?> / <?= e($a['total_points']) ?> — <?= e($a['finished_at']) ?>
                <a href="/result.php?attempt=<?= $a['id'] ?>">Details</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>
