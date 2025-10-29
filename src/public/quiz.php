<?php
require __DIR__ . '/../app/session.php';
require_login();
$pdo = require __DIR__ . '/../app/db.php';

$quiz_id = (int)($_GET['id'] ?? 0);
if ($quiz_id <= 0) redirect('/quizzes.php');

// Check published
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ? AND status = 'published' LIMIT 1");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();
if (!$quiz) {
    flash_set('error','Quiz nicht gefunden oder nicht veröffentlicht.');
    redirect('/quizzes.php');
}

// count total points
$stmt = $pdo->prepare("SELECT SUM(points) AS total FROM questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$total = (int)$stmt->fetchColumn();

include __DIR__ . '/../templates/header.php';
?>

<h2><?= e($quiz['title']) ?></h2>
<p><?= nl2br(e($quiz['description'])) ?></p>
<p>Totalpunkte: <?= $total ?></p>

<form method="post" action="./play.php">
    <input type="hidden" name="quiz_id" value="<?= $quiz_id ?>">
    <button type="submit">Quiz starten</button>
</form>

<?php include __DIR__ . '/../templates/footer.php'; ?>
