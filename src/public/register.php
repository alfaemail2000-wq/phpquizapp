<?php
require __DIR__ . '/../app/session.php';
$pdo = require __DIR__ . '/../app/db.php';

$errors = [];
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Ungültige E-Mail';
    if (strlen($pw) < 8) $errors[] = 'Passwort muss min. 8 Zeichen haben';

    if (!$errors) {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
        try {
            $stmt->execute([$email, $hash]);
            flash_set('success','Registrierung erfolgreich. Bitte einloggen.');
            redirect('/login.php');
        } catch (PDOException $e) {
            // Unique constraint
            $errors[] = 'E-Mail bereits registriert';
        }
    }
}

include __DIR__ . '/../templates/header.php';
?>
<h2>Register</h2>
<?php foreach ($errors as $err): ?>
    <p class="error"><?= e($err) ?></p>
<?php endforeach; ?>

<form method="post">
    <input type="email" name="email" placeholder="Email" value="<?= e($email) ?>" required><br><br>
    <input type="password" name="password" placeholder="Passwort" required><br><br>
    <button type="submit">Register</button>
</form>
<?php include __DIR__ . '/../templates/footer.php'; ?>
