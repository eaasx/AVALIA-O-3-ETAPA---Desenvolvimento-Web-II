<?php

session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}
require "../config/conexao.php";
require "../model/Seguidores.php";

$me = $_SESSION['id'];
$alvo = intval($_GET['id'] ?? 0);
$referer = $_SERVER['HTTP_REFERER'] ?? '../view/pesquisa.php';

if ($alvo <= 0 || $alvo === $me) {
    header("Location: $referer");
    exit;
}

if (Seguidores::segue($pdo, $me, $alvo)) {
    Seguidores::deixarSeguir($pdo, $me, $alvo);
} else {
    Seguidores::seguir($pdo, $me, $alvo);
}

header("Location: $referer");
exit;
