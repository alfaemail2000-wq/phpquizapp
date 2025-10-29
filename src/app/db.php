<?php
// app/db.php
$host = '127.0.0.1';
$port = '3306';
$dbname = 'quiz_app';
$user = 'laravel';    // set your DB user
$pass = 'alfa'; // set your DB password

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "connected successfully";
} catch (PDOException $e) {
    die("DB Verbindung fehlgeschlagen: " . $e->getMessage());
}

return $pdo;
