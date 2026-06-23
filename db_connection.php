<?php
<<<<<<< HEAD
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
=======

$databaseUrl = getenv('DATABASE_URL') ?: getenv('MYSQL_URL') ?: '';
$databaseConfig = [];

if ($databaseUrl !== '') {
    $parsedUrl = parse_url($databaseUrl);
    if ($parsedUrl !== false) {
        $databaseConfig = [
            'host' => $parsedUrl['host'] ?? '',
            'port' => isset($parsedUrl['port']) ? (string) $parsedUrl['port'] : '',
            'user' => $parsedUrl['user'] ?? '',
            'password' => $parsedUrl['pass'] ?? '',
            'name' => isset($parsedUrl['path']) ? ltrim($parsedUrl['path'], '/') : '',
        ];
    }
}

$servername = getenv('TIDB_HOST')
    ?: getenv('DB_HOST')
    ?: getenv('MYSQL_HOST')
    ?: ($databaseConfig['host'] ?? '')
    ?: 'mysql';

$username = getenv('TIDB_USER')
    ?: getenv('DB_USER')
    ?: ($databaseConfig['user'] ?? '')
    ?: 'dbuser';

$password = getenv('TIDB_PASSWORD')
    ?: getenv('DB_PASSWORD')
    ?: getenv('DB_PASS')
    ?: ($databaseConfig['password'] ?? '')
    ?: 'dbpassivo';

$dbname = getenv('TIDB_DATABASE')
    ?: getenv('DB_NAME')
    ?: ($databaseConfig['name'] ?? '')
    ?: 'passivo';

$port = getenv('TIDB_PORT')
    ?: getenv('DB_PORT')
    ?: ($databaseConfig['port'] ?? '')
    ?: '3306';

$charset = getenv('DB_CHARSET') ?: 'utf8mb4';
$dsn = "mysql:host=$servername;port=$port;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

$sslEnabled = getenv('DB_SSL') === 'true'
    || getenv('TIDB_SSL') === 'true'
    || (bool) getenv('TIDB_HOST')
    || $databaseUrl !== '';

if ($sslEnabled) {
    $caPath = getenv('DB_SSL_CA') ?: getenv('TIDB_SSL_CA');
    if ($caPath && file_exists($caPath)) {
        $options[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    } else {
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    }
>>>>>>> 78f4d48 (Preparar projeto para Vercel com TiDB)
}

try {
    $conn = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die('Conexão falhou: ' . $e->getMessage());
}
