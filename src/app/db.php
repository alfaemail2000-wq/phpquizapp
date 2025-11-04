<?php
//// app/db.php
//$host = '127.0.0.1';
//$port = '3306';
//$dbname = 'quiz_app';
//$user = 'laravel';    // set your DB user
//$pass = 'alfa'; // set your DB password
//
//$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
//$options = [
//    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//];
//
//try {
//    $pdo = new PDO($dsn, $user, $pass, $options);
//    echo "connected successfully";
//} catch (PDOException $e) {
//    die("DB Verbindung fehlgeschlagen: " . $e->getMessage());
//}
//
//return $pdo;



class Db
{
    public $host;
    public $port;
    public $dbname;
    public $user;
    public $pass;

    // Konstruktor
    public function __construct($host, $port, $dbname, $user, $pass)
    {
        $this->host = $host;
        $this->port = $port;
        $this->dbname = $dbname;
        $this->user = $user;
        $this->pass = $pass;
    }

    // Verbindung herstellen
    public function connect()
    {
        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        try {
            $pdo = new PDO($dsn, $this->user, $this->pass, $options);
            echo "Connected successfully<br>"; // optional for testing
        } catch (PDOException $e) {
            die("DB Verbindung fehlgeschlagen: " . $e->getMessage());
        }

        return $pdo;
    }
}

// create the object and connect automatically
$db = new Db('127.0.0.1', '3306', 'quiz_app', 'laravel', 'alfa');
return $db->connect();
