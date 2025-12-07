<?php

class Usuario {

    public static function findByEmail($pdo, $email) {
        $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $sql->execute([$email]);
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public static function login($pdo, $email) {
        return self::findByEmail($pdo, $email);
    }

    public static function emailExiste($pdo, $email) {
        $sql = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $sql->execute([$email]);
        return $sql->fetchColumn() !== false;
    }

    public static function usernameExiste($pdo, $username) {
        $sql = $pdo->prepare("SELECT id FROM usuarios WHERE username = ?");
        $sql->execute([$username]);
        return $sql->fetchColumn() !== false;
    }

    public static function cadastrar($pdo, $dados) {
        $sql = $pdo->prepare("INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero) VALUES (?, ?, ?, ?, ?, ?)");
        return $sql->execute([
            $dados['nome'],
            $dados['username'],
            $dados['email'],
            $dados['senha'],
            $dados['data_nascimento'],
            $dados['genero']
        ]);
    }

    public static function getById($pdo, $id) {
        $sql = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $sql->execute([$id]);
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public static function atualizarDados($pdo, $id, $nome, $username, $email) {
        $sql = $pdo->prepare("UPDATE usuarios SET nome = ?, username = ?, email = ? WHERE id = ?");
        return $sql->execute([$nome, $username, $email, $id]);
    }

    public static function atualizarFoto($pdo, $id, $foto_binario) {
        $sql = $pdo->prepare("UPDATE usuarios SET foto = ? WHERE id = ?");
        return $sql->execute([$foto_binario, $id]);
    }

    public static function emailExisteParaOutro($pdo, $email, $meu_id) {
        $sql = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id <> ?");
        $sql->execute([$email, $meu_id]);
        return $sql->fetchColumn() !== false;
    }

    public static function usernameExisteParaOutro($pdo, $username, $meu_id) {
        $sql = $pdo->prepare("SELECT id FROM usuarios WHERE username = ? AND id <> ?");
        $sql->execute([$username, $meu_id]);
        return $sql->fetchColumn() !== false;
    }
}
