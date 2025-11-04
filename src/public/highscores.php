<?php
require __DIR__ . '/../app/session.php';
$pdo = require __DIR__ . '/../app/db.php';

$quiz = (int)($_GET['quiz'] ?? 0);
if (!$quiz) { redirect('/quizzes.php'); }

$stmt = $pdo->prepare("
  SELECT u.email, a.score, a.duration_seconds, a.finished_at
  FROM attempts a
  JOIN users u ON u.id = a.user_id
  WHERE a.quiz_id = ? AND a.finished_at IS NOT NULL
  ORDER BY a.score DESC, a.duration_seconds ASC, a.finished_at ASC
  LIMIT 10
");
$stmt->execute([$quiz]);
$rows = $stmt->fetchAll();

include __DIR__ . '/../templates/header.php';
?>
<h2>Highscores</h2>
<ol>
    <?php foreach ($rows as $r): ?>
        <li><?= e($r['email']) ?> — <?= e($r['score']) ?> (<?= e($r['duration_seconds']) ?>s)</li>
    <?php endforeach; ?>
</ol>
<?php include __DIR__ . '/../templates/footer.php'; ?>
