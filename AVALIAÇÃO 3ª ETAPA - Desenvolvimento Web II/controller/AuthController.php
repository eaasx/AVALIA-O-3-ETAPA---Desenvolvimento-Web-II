<?php
session_start();
require "../config/conexao.php";
require "../model/Usuario.php";

$email_raw = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

$_SESSION['old'] = ['email' => $email_raw];

$email = filter_var($email_raw, FILTER_SANITIZE_EMAIL);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['errors']['login'] = "E-mail inválido.";
    header("Location: ../index.php");
    exit;
}

$user = Usuario::login($pdo, $email);

if ($user && password_verify($senha, $user['senha'])) {
    session_regenerate_id(true);
    $_SESSION['id'] = $user['id'];
    unset($_SESSION['old'], $_SESSION['errors']);
    header("Location: ../view/feed.php");
    exit;
} else {
    $_SESSION['errors']['login'] = "E-mail ou senha incorretos.";
    header("Location: ../index.php");
    exit;
}
