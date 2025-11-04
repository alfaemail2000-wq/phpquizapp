<?php
require __DIR__ . '/../app/session.php';
require_login();
$pdo = require __DIR__ . '/../app/db.php';

$attempt_id = (int)($_GET['attempt'] ?? 0);
$stmt = $pdo->prepare("SELECT a.*, q.title FROM attempts a JOIN quizzes q ON q.id = a.quiz_id WHERE a.id = ? AND a.user_id = ?");
$stmt->execute([$attempt_id, $_SESSION['user_id']]);
$attempt = $stmt->fetch();
if (!$attempt) {
    flash_set('error','Attempt nicht gefunden.');
    redirect('/quizzes.php');
}

// fetch answers and questions
$stmt = $pdo->prepare("SELECT aa.*, qu.text AS question_text, op.text AS option_text
  FROM attempt_answers aa
  JOIN questions qu ON qu.id = aa.question_id
  LEFT JOIN options op ON op.id = aa.selected_option_id
  WHERE aa.attempt_id = ?");
$stmt->execute([$attempt_id]);
$answers = $stmt->fetchAll();

include __DIR__ . '/../templates/header.php';
?>
<h2>Ergebnis: <?= e($attempt['title']) ?></h2>
<p>Punkte: <?= e($attempt['score']) ?> / <?= e($attempt['total_points']) ?></p>
<p>Dauer: <?= e($attempt['duration_seconds']) ?> Sekunden</p>

<h3>Antworten</h3>
<ul>
    <?php foreach ($answers as $a): ?>
        <li><strong><?= e($a['question_text']) ?></strong><br>
            Gewählte Antwort: <?= e($a['option_text']) ?> — <?= $a['is_correct'] ? 'richtig' : 'falsch' ?>
        </li>
    <?php endforeach; ?>
</ul>

<?php include __DIR__ . '/../templates/footer.php'; ?>
