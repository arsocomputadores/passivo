<?php
$servername = getenv('DB_HOST') ?: 'mysql';
$username = getenv('DB_USER') ?: 'dbuser';
$password = getenv('DB_PASS') ?: 'dbpassivo';
$dbname = getenv('DB_NAME') ?: 'passivo';
$port = getenv('DB_PORT') ?: '4000';
$charset = getenv('DB_CHARSET') ?: 'utf8mb4';
$sslCa = getenv('DB_SSL_CA_PATH') ?: getenv('DB_SSL_CA');

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $servername, $port, $dbname, $charset);
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

if ($sslCa) {
    $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
}

try {
    $conn = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("Conexão falhou: " . $e->getMessage());
}
?>