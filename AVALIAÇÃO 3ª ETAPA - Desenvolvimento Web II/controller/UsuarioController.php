<?php
require "../config/conexao.php";
require "../model/Usuario.php";
session_start();

$nome = $_POST["nome"];
$username = $_POST["username"];
$email = $_POST["email"];
$senha = $_POST["senha"];
$confirmar = $_POST["confirmar"];
$data_nascimento = $_POST["data_nascimento"];
$genero = $_POST["genero"];

if (Usuario::emailExiste($pdo, $email)) {
    header("Location: ../view/cadastro.php?erro=email");
    exit;
}

if (Usuario::usernameExiste($pdo, $username)) {
    header("Location: ../view/cadastro.php?erro=username");
    exit;
}

if ($senha !== $confirmar) {
    header("Location: ../view/cadastro.php?erro=senha");
    exit;
}

$dados = [
    "nome" => $nome,
    "username" => $username,
    "email" => $email,
    "senha" => password_hash($senha, PASSWORD_DEFAULT),
    "data_nascimento" => $data_nascimento,
    "genero" => $genero
];

Usuario::cadastrar($pdo, $dados);
header("Location: ../view/index.php?sucesso=1");
