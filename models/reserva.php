<?php
require_once __DIR__ . '/../config/conexao.php';

class Reserva {

    public static function verificarDisponibilidade(int $id_recurso, string $data, string $inicio, string $fim): bool {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare(
            "SELECT id FROM reservas
             WHERE id_recurso = ? AND data = ? AND status != 'cancelled'
             AND (hora_inicio < ? AND hora_fim > ?)"
        );
        $stmt->bind_param("isss", $id_recurso, $data, $fim, $inicio);
        $stmt->execute();
        $conflitos = $stmt->get_result()->num_rows;
        $conn->close();
        return $conflitos === 0;
    }

    public static function criar(int $id_usuario, int $id_recurso, string $data, string $inicio, string $fim, string $observacao = ''): array {
        if ($inicio >= $fim) {
            return ['erro' => 'Hora final deve ser maior que a hora inicial'];
        }
        if (!self::verificarDisponibilidade($id_recurso, $data, $inicio, $fim)) {
            return ['erro' => 'Horário indisponível para este recurso'];
        }

        $conn = Conexao::conectar();
        $stmt = $conn->prepare(
            "INSERT INTO reservas (id_usuario, id_recurso, data, hora_inicio, hora_fim, observacao, status)
             VALUES (?, ?, ?, ?, ?, ?, 'confirmed')"
        );
        $stmt->bind_param("iissss", $id_usuario, $id_recurso, $data, $inicio, $fim, $observacao);

        if ($stmt->execute()) {
            $id = $conn->insert_id;
            $conn->close();
            return ['sucesso' => 'Reserva criada com sucesso', 'id' => $id];
        }

        $erro = $conn->error;
        $conn->close();
        return ['erro' => "Erro ao criar reserva: $erro"];
    }

    public static function listar(?int $id_usuario = null): array {
        $conn  = Conexao::conectar();
        $where = $id_usuario ? "WHERE r.id_usuario = $id_usuario" : "";
        $sql   = "SELECT r.*,
                         u.nome   AS usuario_nome,
                         rec.nome AS recurso_nome,
                         rec.tipo AS recurso_tipo
                  FROM reservas r
                  LEFT JOIN usuarios u   ON r.id_usuario = u.id
                  LEFT JOIN recursos rec ON r.id_recurso  = rec.id
                  $where
                  ORDER BY r.data DESC, r.hora_inicio DESC";
        $data  = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
        $conn->close();
        return $data;
    }

    public static function buscarPorId(int $id): ?array {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare(
            "SELECT r.*, u.nome AS usuario_nome, rec.nome AS recurso_nome
             FROM reservas r
             LEFT JOIN usuarios u   ON r.id_usuario = u.id
             LEFT JOIN recursos rec ON r.id_recurso  = rec.id
             WHERE r.id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $conn->close();
        return $data ?: null;
    }

    public static function cancelar(int $id): bool {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("UPDATE reservas SET status = 'cancelled' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $conn->close();
        return $ok;
    }

    public static function contarHoje(): int {
        $conn  = Conexao::conectar();
        $hoje  = date('Y-m-d');
        $stmt  = $conn->prepare("SELECT COUNT(*) FROM reservas WHERE data = ?");
        $stmt->bind_param("s", $hoje);
        $stmt->execute();
        $total = (int)$stmt->get_result()->fetch_row()[0];
        $conn->close();
        return $total;
    }
}
