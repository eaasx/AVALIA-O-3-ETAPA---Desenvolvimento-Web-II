<?php

session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}
require "../config/conexao.php";
require "../model/Post.php";

$post_id = intval($_GET['id'] ?? 0);
if ($post_id <= 0) {
    header("Location: ../view/feed.php");
    exit;
}


Post::curtir($pdo, $post_id);

header("Location: ../view/feed.php");
exit;
