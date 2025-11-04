<?php
require __DIR__ . '/../../app/session.php';
require_admin();
$pdo = require __DIR__ . '/../../app/db.php';

$quiz_id = (int)($_GET['quiz'] ?? 0);
if (!$quiz_id) redirect('/admin/quizzes.php');

$quizStmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$quizStmt->execute([$quiz_id]);
$quiz = $quizStmt->fetch();
if (!$quiz) { flash_set('error','Quiz nicht gefunden'); redirect('/admin/quizzes.php'); }

// handle create question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_question'])) {
    $text = trim($_POST['text'] ?? '');
    $points = (int)($_POST['points'] ?? 1);
    if ($text !== '') {
        $ins = $pdo->prepare("INSERT INTO questions (quiz_id, text, points) VALUES (?, ?, ?)");
        $ins->execute([$quiz_id, $text, $points]);
        flash_set('success','Frage angelegt.');
        redirect("/admin/questions.php?quiz=$quiz_id");
    } else flash_set('error','Text erforderlich.');
}

// fetch questions
$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY id ASC");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();

include __DIR__ . '/../../templates/header.php';
?>
<h2>Fragen für: <?= e($quiz['title']) ?></h2>

<form method="post">
    <textarea name="text" placeholder="Fragetext"></textarea><br>
    <input type="number" name="points" value="1" min="1"> Punkte<br>
    <button name="create_question" type="submit">Frage anlegen</button>
</form>

<ul>
    <?php foreach ($questions as $q): ?>
        <li>
            <?= e($q['text']) ?> (<?= e($q['points']) ?> Punkte)
            <a href="../admin/question_edit.php  ?id=<?= $q['id'] ?>">Bearbeiten</a>
            <a href="../admin/option_edit.php?question=<?= $q['id'] ?>">Optionen</a>
        </li>
    <?php endforeach; ?>
</ul>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
