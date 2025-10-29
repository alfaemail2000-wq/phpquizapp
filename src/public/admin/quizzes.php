<?php
require __DIR__ . '/../../app/session.php';
require_admin();
$pdo = require __DIR__ . '/../../app/db.php';

$stmt = $pdo->query("SELECT q.*, u.email AS creator FROM quizzes q JOIN users u ON u.id = q.created_by ORDER BY q.created_at DESC");
$quizzes = $stmt->fetchAll();

include __DIR__ . '/../../templates/header.php';
?>
<h2>Admin: Quizverwaltung</h2>
<a href="../admin/quiz_create.php">Neues Quiz anlegen</a>
<ul>
    <?php foreach ($quizzes as $q): ?>
        <li>
            <?= e($q['title']) ?> (<?= e($q['status']) ?>) — von <?= e($q['creator']) ?>
            <a href="../admin/quiz_edit.php?id=<?= $q['id'] ?>">Bearbeiten</a>
            <a href="../admin/questions.php?quiz=<?= $q['id'] ?>">Fragen</a>
        </li>
    <?php endforeach; ?>
</ul>
<?php include __DIR__ . '/../../templates/footer.php'; ?>
