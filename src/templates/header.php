<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quiz App</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; }
        nav a { margin-right: 10px; }
        .error { color: #b00; }
        .success { color: green; }
    </style>
</head>
<body>

<nav>
    <a href="<?= BASE_URL ?>/index.php">Home</a>
    <a href="<?= BASE_URL ?>/quizzes.php">Quizzes</a>

    <?php if (is_logged_in()): ?>
        <a href="<?= BASE_URL ?>/my_scores.php">My Scores</a>

        <?php if (is_admin()): ?>
            <a href="<?= BASE_URL ?>/admin/quizzes.php">Admin</a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/logout.php">Logout</a>
        <span>👋 <?= e($_SESSION['user_email'] ?? '') ?></span>

    <?php else: ?>
        <a href="<?= BASE_URL ?>/login.php">Login</a>
        <a href="<?= BASE_URL ?>/register.php">Register</a>
    <?php endif; ?>
</nav>

<hr>

<?php //if ($m = flash_get('error')): ?>
<!--    <p class="error">--><?php //= e($m) ?><!--</p>-->
<?php //endif; ?>
<?php //if ($m = flash_get('success')): ?>
<!--    <p class="success">--><?php //= e($m) ?><!--</p>-->
<?php //endif; ?>
