<?php

session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}
require "../config/conexao.php";
require "../model/Usuario.php";

$id = $_SESSION['id'];
$nome = trim($_POST['nome'] ?? '');
$username = trim($_POST['username'] ?? '');
$email_raw = trim($_POST['email'] ?? '');

$errors = [];

if ($nome === '' || $username === '' || $email_raw === '') {
    $errors[] = "Todos os campos são obrigatórios.";
}

$email = filter_var($email_raw, FILTER_SANITIZE_EMAIL);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "E-mail inválido.";


if (Usuario::emailExisteParaOutro($pdo, $email, $id)) $errors[] = "E-mail já em uso por outro usuário.";
if (Usuario::usernameExisteParaOutro($pdo, $username, $id)) $errors[] = "Nome de usuário já em uso por outro usuário.";

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: ../view/perfil.php");
    exit;
}


Usuario::atualizarDados($pdo, $id, $nome, $username, $email);


if (!empty($_FILES['foto']['tmp_name'])) {
    $tmp = $_FILES['foto']['tmp_name'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $tmp);
    finfo_close($finfo);
    if (!in_array($mime, ['image/jpeg','image/png','image/gif'])) {
        $_SESSION['errors'] = ["Tipo de imagem inválido. Use JPG/PNG/GIF."];
        header("Location: ../view/perfil.php");
        exit;
    }
    $foto_bin = file_get_contents($tmp);
    Usuario::atualizarFoto($pdo, $id, $foto_bin);
}

$_SESSION['msg'] = "Perfil atualizado com sucesso.";
header("Location: ../view/perfil.php");
exit;
