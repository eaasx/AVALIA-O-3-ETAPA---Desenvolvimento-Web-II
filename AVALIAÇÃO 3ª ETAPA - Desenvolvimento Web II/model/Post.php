<?php

class Post {

    public static function criar($pdo, $usuario_id, $conteudo) {
        $sql = $pdo->prepare("INSERT INTO posts (usuario_id, conteudo) VALUES (?, ?)");
        return $sql->execute([$usuario_id, $conteudo]);
    }

    public static function listar($pdo, $id_usuario) {
        $sql = $pdo->prepare("
            SELECT p.*, u.nome, u.username, u.foto
            FROM posts p
            JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.usuario_id IN (
                SELECT seguido_id FROM seguidores WHERE seguidor_id = ?
                UNION SELECT ?
            )
            ORDER BY p.data_criacao DESC
        ");
        $sql->execute([$id_usuario, $id_usuario]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

  
    public static function curtir($pdo, $post_id) {
        $sql = $pdo->prepare("UPDATE posts SET curtidas = curtidas + 1 WHERE id = ?");
        return $sql->execute([$post_id]);
    }
}
