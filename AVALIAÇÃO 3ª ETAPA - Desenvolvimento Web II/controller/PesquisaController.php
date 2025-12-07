<?php

session_start();
require "../config/conexao.php";
require "../model/Seguidores.php";

$termo_raw = trim($_POST['buscar'] ?? '');
$termo = filter_var($termo_raw, FILTER_SANITIZE_STRING);

$_SESSION['pesquisa'] = $termo === '' ? [] : Seguidores::pesquisar($pdo, $termo);
header("Location: ../view/pesquisa.php");
exit;
