<?php
require __DIR__ . '/../../app/session.php';
require_admin();
$pdo = require __DIR__ . '/../../app/db.php';

// Get question ID from URL
$id = (int)($_GET['id'] ?? 0);

// Fetch the question from DB
$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$id]);
$q = $stmt->fetch();

if (!$q) {
    flash_set('error', 'Frage nicht gefunden');
    redirect('/admin/quizzes.php');
}

// Handle form submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['text'] ?? '');
    $points = (int)($_POST['points'] ?? 1);

    if ($text === '') $errors[] = 'Text erforderlich';
    if ($points < 1) $errors[] = 'Punkte müssen >= 1 sein';

    if (!$errors) {
        $update = $pdo->prepare("UPDATE questions SET text=?, points=? WHERE id=?");
        $update->execute([$text, $points, $id]);
        flash_set('success', 'Frage gespeichert.');
        redirect("/admin/questions.php?quiz={$q['quiz_id']}");
    }
}

include __DIR__ . '/../../templates/header.php';
?>

<h2>Frage bearbeiten</h2>

<?php foreach ($errors as $err): ?>
    <p class="error"><?= e($err) ?></p>
<?php endforeach; ?>

<form method="post">
    <label>Fragetext:</label><br>
    <textarea name="text" rows="4" cols="50"><?= e($q['text']) ?></textarea><br><br>

    <label>Punkte:</label><br>
    <input type="number" name="points" value="<?= e($q['points']) ?>" min="1"><br><br>

    <button type="submit">Speichern ✅</button>
</form>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
