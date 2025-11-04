<?php
require __DIR__ . '/../app/session.php';

// use our Db.php that automatically connects and returns $pdo
$pdo = require __DIR__ . '/../app/Db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';

    // prepare and execute query
    $stmt = $pdo->prepare("SELECT id, email, password_hash, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pw, $user['password_hash'])) {
        // Login erfolgreich
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Login fehlgeschlagen!";
    }
}
?>

<?php include __DIR__ . '/../templates/header.php'; ?>
<h2>Login</h2>
<?php if ($error): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form method="post">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Passwort" required><br>
    <button type="submit">Login</button>
</form>
<?php include __DIR__ . '/../templates/footer.php'; ?>
