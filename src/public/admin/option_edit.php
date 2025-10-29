<?php
require __DIR__ . '/../../app/session.php';
require_admin();
$pdo = require __DIR__ . '/../../app/db.php';

$question_id = (int)($_GET['question'] ?? 0);
if (!$question_id) redirect('/admin/quizzes.php');

$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$question_id]);
$question = $stmt->fetch();
if (!$question) { flash_set('error','Frage nicht gefunden'); redirect('/admin/quizzes.php'); }

// create option
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_option'])) {
    $text = trim($_POST['text'] ?? '');
    $is_correct = isset($_POST['is_correct']) ? 1 : 0;
    if ($text !== '') {
        // if is_correct set, make sure other options set to 0
        if ($is_correct) {
            $pdo->prepare("UPDATE options SET is_correct = 0 WHERE question_id = ?")->execute([$question_id]);
        }
        $ins = $pdo->prepare("INSERT INTO options (question_id, text, is_correct) VALUES (?, ?, ?)");
        $ins->execute([$question_id, $text, $is_correct]);
        flash_set('success','Option angelegt.');
        redirect("/admin/option_edit.php?question=$question_id");
    } else flash_set('error','Text erforderlich.');
}

// delete option
if (isset($_GET['delete'])) {
    $optid = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM options WHERE id = ? AND question_id = ?")->execute([$optid, $question_id]);
    flash_set('success','Option gelöscht.');
    redirect("/admin/option_edit.php?question=$question_id");
}

// fetch options
$stmt = $pdo->prepare("SELECT * FROM options WHERE question_id = ?");
$stmt->execute([$question_id]);
$options = $stmt->fetchAll();

include __DIR__ . '/../../templates/header.php';
?>
<h2>Optionen für Frage: <?= e($question['text']) ?></h2>

<form method="post">
    <input type="text" name="text" placeholder="Antworttext">
    <label><input type="checkbox" name="is_correct"> richtig</label>
    <button name="create_option" type="submit">Option hinzufügen</button>
</form>

<ul>
    <?php foreach ($options as $o): ?>
        <li>
            <?= e($o['text']) ?> <?= $o['is_correct'] ? '(richtig)' : '' ?>
            <a href="../admin/option_edit.php?question=<?= $question_id ?>&delete=<?= $o['id'] ?>">löschen</a>
        </li>
    <?php endforeach; ?>
</ul>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
