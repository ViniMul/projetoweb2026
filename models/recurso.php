<?php
require_once __DIR__ . '/../config/conexao.php';

class Recurso {

    public static function listar(): array {
        $conn   = Conexao::conectar();
        $result = $conn->query("SELECT * FROM recursos ORDER BY nome ASC");
        $data   = $result->fetch_all(MYSQLI_ASSOC);
        $conn->close();
        return $data;
    }

    public static function buscarPorId(int $id): ?array {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("SELECT * FROM recursos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $conn->close();
        return $data ?: null;
    }

    public static function criar(string $nome, string $tipo, int $capacidade, string $localizacao, string $descricao = ''): int|false {
        $conn   = Conexao::conectar();
        $status = 'available';
        $stmt   = $conn->prepare("INSERT INTO recursos (nome, tipo, capacidade, localizacao, descricao, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisss", $nome, $tipo, $capacidade, $localizacao, $descricao, $status);
        $ok = $stmt->execute();
        $id = $ok ? $conn->insert_id : false;
        $conn->close();
        return $id;
    }

    public static function atualizar(int $id, array $campos): bool {
        $conn      = Conexao::conectar();
        $permitidos = ['nome','tipo','capacidade','localizacao','descricao','status'];
        $sets = $tipos = '';
        $valores = [];

        foreach ($campos as $k => $v) {
            if (in_array($k, $permitidos)) {
                $sets    .= "$k = ?, ";
                $tipos   .= 's';
                $valores[] = $v;
            }
        }

        if (!$sets) { $conn->close(); return false; }

        $sets    = rtrim($sets, ', ');
        $tipos  .= 'i';
        $valores[] = $id;

        $stmt = $conn->prepare("UPDATE recursos SET $sets WHERE id = ?");
        $stmt->bind_param($tipos, ...$valores);
        $ok = $stmt->execute();
        $conn->close();
        return $ok;
    }
}
