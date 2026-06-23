<?php

require_once dirname(__DIR__) . '/auth.php';
require_once dirname(__DIR__) . '/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = (string) ($_POST['password'] ?? '');

    $stmt = $conn->prepare('SELECT * FROM usuario WHERE usuario = :user OR nome = :user LIMIT 1');
    $stmt->bindValue(':user', $user, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetch();

    $passwordMatches = false;
    if ($result && isset($result['senha'])) {
        $storedPassword = (string) $result['senha'];
        $passwordMatches = hash_equals($storedPassword, $pass) || password_verify($pass, $storedPassword);
    }

    if ($result && $passwordMatches) {
        login_user($result);
        header('Location: ../home.php');
        exit();
    }

    set_flash_message('Usuário ou senha inválidos.');
    header('Location: ../index.php');
    exit();
}
