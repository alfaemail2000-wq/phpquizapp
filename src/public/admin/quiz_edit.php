<?php
require __DIR__ . '/../../app/session.php';
require_admin();
$pdo = require __DIR__ . '/../../app/db.php';

$id = (int)($_GET['id'] ?? 0);
print_r($id)  ;
$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$id]);
$q = $stmt->fetch();
if (!$q) { flash_set('error','Frage nicht gefunden'); redirect('/admin/quizzes.php'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['text'] ?? '');
    $points = (int)($_POST['points'] ?? 1);
    if ($text === '') $errors[] = 'Text erforderlich';
    if (!$errors) {
        $u = $pdo->prepare("UPDATE questions SET text=?, points=? WHERE id=?");
        $u->execute([$text, $points, $id]);
        flash_set('success','Frage gespeichert.');
        redirect("/admin/questions.php?quiz={$q['quiz_id']}");
    }
}

include __DIR__ . '/../../templates/header.php';
?>
<h2>Frage bearbeiten</h2>
<?php foreach ($errors as $err): ?><p class="error"><?= e($err) ?></p><?php endforeach; ?>

<form method="post">
    <textarea name="text"><?= e($q['text']) ?></textarea><br>
    <input type="number" name="points" value="<?= e($q['points']) ?>"><br>
    <button type="submit">Speichern</button>
</form>
<?php include __DIR__ . '/../../templates/footer.php'; ?>
