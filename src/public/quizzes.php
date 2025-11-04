<?php
require __DIR__ . '/../app/session.php';
$pdo = require __DIR__ . '/../app/db.php'; // holt PDO aus deiner Db-Klasse

// Abfrage vorbereiten
$stmt = $pdo->prepare("
    SELECT q.*, u.email AS creator 
    FROM quizzes q 
    JOIN users u ON u.id = q.created_by 
    WHERE q.status = 'published' 
    ORDER BY q.created_at DESC
");
$stmt->execute();
$quizzes = $stmt->fetchAll();

include __DIR__ . '/../templates/header.php';
?>
<h2>Verfügbare Quizze</h2>
<?php if (empty($quizzes)): ?>
    <p>Keine veröffentlichten Quizze.</p>
<?php else: ?>
    <ul>
        <?php foreach ($quizzes as $q): ?>
            <li>
                <strong><?= e($q['title']) ?></strong> — von <?= e($q['creator']) ?>
                <a href="./quiz.php?id=<?= $q['id'] ?>">Details + Start</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php include __DIR__ . '/../templates/footer.php'; ?>
