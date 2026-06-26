<?php
require_once __DIR__ . '/../config/conexao.php';

class Usuario {

    public static function listar(): array {
        $conn   = Conexao::conectar();
        $result = $conn->query("SELECT id, nome, email, cargo, departamento, criado_em FROM usuarios ORDER BY nome ASC");
        $data   = $result->fetch_all(MYSQLI_ASSOC);
        $conn->close();
        return $data;
    }

    public static function buscarPorId(int $id): ?array {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("SELECT id, nome, email, cargo, departamento, criado_em FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $conn->close();
        return $data ?: null;
    }

    public static function login(string $email, string $senha): ?array {
        $conn = Conexao::conectar();
        $hash = md5($senha); // produção: use password_hash/verify
        $stmt = $conn->prepare("SELECT id, nome, email, cargo, departamento FROM usuarios WHERE email = ? AND senha = ? LIMIT 1");
        $stmt->bind_param("ss", $email, $hash);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $conn->close();
        return $data ?: null;
    }

    public static function atualizar(int $id, string $nome, string $email, string $cargo, string $departamento): bool {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("UPDATE usuarios SET nome=?, email=?, cargo=?, departamento=? WHERE id=?");
        $stmt->bind_param("ssssi", $nome, $email, $cargo, $departamento, $id);
        $ok = $stmt->execute();
        $conn->close();
        return $ok;
    }
}
