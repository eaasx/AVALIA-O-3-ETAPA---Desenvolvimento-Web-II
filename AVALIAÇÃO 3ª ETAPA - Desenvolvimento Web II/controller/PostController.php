<?php

session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}
require "../config/conexao.php";
require "../model/Post.php";

$conteudo = trim($_POST['conteudo'] ?? '');
if ($conteudo === '') {
    $_SESSION['errors'] = ["O post não pode ficar vazio."];
    header("Location: ../view/feed.php");
    exit;
}

Post::criar($pdo, $_SESSION['id'], $conteudo);
header("Location: ../view/feed.php");
exit;
