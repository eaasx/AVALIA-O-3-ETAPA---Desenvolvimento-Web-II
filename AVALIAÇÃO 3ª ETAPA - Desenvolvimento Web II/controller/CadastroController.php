<?php

session_start();
require "../config/conexao.php";
require "../model/Usuario.php";

$nome = trim($_POST['nome'] ?? '');
$username = trim($_POST['username'] ?? '');
$email_raw = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$confirmar = $_POST['confirmar'] ?? '';
$data_nascimento = $_POST['data_nascimento'] ?? '';
$genero_in = $_POST['genero'] ?? '';

$errors = [];
$old = [
    'nome' => $nome,
    'username' => $username,
    'email' => $email_raw,
    'data_nascimento' => $data_nascimento,
    'genero' => $genero_in
];


if ($nome === '' || $username === '' || $email_raw === '' || $senha === '' || $confirmar === '' || $data_nascimento === '' || $genero_in === '') {
    $errors[] = "Todos os campos são obrigatórios.";
}


$email = filter_var($email_raw, FILTER_SANITIZE_EMAIL);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "E-mail inválido.";
}


$valid_date = false;
if ($data_nascimento !== '') {
    $d = DateTime::createFromFormat('Y-m-d', $data_nascimento);
    $valid_date = $d && $d->format('Y-m-d') === $data_nascimento && $d <= new DateTime();
    if (!$valid_date) $errors[] = "Data de nascimento inválida.";
}


$genero_map = [
    'F' => 'feminino',
    'M' => 'masculino',
    'O' => 'outro',
    'feminino' => 'feminino',
    'masculino' => 'masculino',
    'outro' => 'outro'
];
$genero = $genero_map[$genero_in] ?? null;
if ($genero === null) $errors[] = "Gênero inválido.";


if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{6,}$/', $senha)) {
    $errors[] = "Senha fraca: mínimo 6 caracteres, pelo menos 1 letra maiúscula e 1 número.";
}


if ($senha !== $confirmar) $errors[] = "Senha e confirmação não coincidem.";


if (Usuario::emailExiste($pdo, $email)) $errors[] = "E-mail já cadastrado.";
if (Usuario::usernameExiste($pdo, $username)) $errors[] = "Nome de usuário já existe.";

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header("Location: ../view/cadastro.php");
    exit;
}

$dados = [
    'nome' => $nome,
    'username' => $username,
    'email' => $email,
    'senha' => password_hash($senha, PASSWORD_DEFAULT),
    'data_nascimento' => $data_nascimento,
    'genero' => $genero
];

Usuario::cadastrar($pdo, $dados);
$_SESSION['sucesso'] = "Cadastro realizado com sucesso. Faça login.";
header("Location: ../index.php");
exit;
