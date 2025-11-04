<?php
require __DIR__ . '/../../app/session.php';
require_admin();
$pdo = require __DIR__ . '/../../app/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc  = trim($_POST['description'] ?? '');

    if ($title === "") {
        $errors[] = "Titel darf nicht leer sein.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO quizzes (title, description, status, created_by) VALUES (?, ?, 'draft', ?)");
        $stmt->execute([$title, $desc, $_SESSION['user_id']]);
        header("Location: quizzes.php");
        exit;
    }
}

include __DIR__ . '/../../templates/header.php';
?>

<h2>Neues Quiz</h2>

<?php foreach ($errors as $e): ?>
    <p style="color:red"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<form method="post">
    <label>Titel:</label><br>
    <input type="text" name="title"><br><br>

    <label>Beschreibung:</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Erstellen ✅</button>
</form>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
