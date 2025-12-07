<?php

class Seguidores {

    public static function pesquisar($pdo, $termo) {
        $like = "%$termo%";
        $sql = $pdo->prepare("SELECT id, nome, username, foto FROM usuarios WHERE nome LIKE ? OR username LIKE ? ORDER BY nome");
        $sql->execute([$like, $like]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function segue($pdo, $seguidor, $seguido) {
        $sql = $pdo->prepare("SELECT id FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?");
        $sql->execute([$seguidor, $seguido]);
        return $sql->fetchColumn() !== false;
    }

    public static function seguir($pdo, $seguidor, $seguido) {
        if ($seguidor == $seguido) return false;
        if (self::segue($pdo, $seguidor, $seguido)) return false;
        $sql = $pdo->prepare("INSERT INTO seguidores (seguidor_id, seguido_id) VALUES (?, ?)");
        return $sql->execute([$seguidor, $seguido]);
    }

    public static function deixarSeguir($pdo, $seguidor, $seguido) {
        $sql = $pdo->prepare("DELETE FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?");
        return $sql->execute([$seguidor, $seguido]);
    }
}
