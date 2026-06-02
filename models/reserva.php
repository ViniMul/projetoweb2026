<?php
require_once __DIR__ . '/../config/conexao.php';

class Reserva {

    public static function verificarDisponibilidade($id_recurso, $data, $inicio, $fim) {
        $conn = Conexao::conectar();

        $sql = "SELECT id FROM reservas 
                WHERE id_recurso = ?
                AND data = ?
                AND (
                    hora_inicio < ?
                    AND hora_fim > ?
                )";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $id_recurso, $data, $fim, $inicio);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->num_rows === 0;
    }

    public static function criar($id_usuario, $id_recurso, $data, $inicio, $fim) {
        $conn = Conexao::conectar();

        
        if ($inicio >= $fim) {
            return ["erro" => "Hora final deve ser maior que a inicial"];
        }

        
        if (!self::verificarDisponibilidade($id_recurso, $data, $inicio, $fim)) {
            return ["erro" => "Horário indisponível"];
        }

        $sql = "INSERT INTO reservas (id_usuario, id_recurso, data, hora_inicio, hora_fim)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $id_usuario, $id_recurso, $data, $inicio, $fim);

        if ($stmt->execute()) {
            return ["sucesso" => "Reserva criada com sucesso"];
        }

        return ["erro" => "Erro ao criar reserva"];
    }

    public static function listar() {
        $conn = Conexao::conectar();

        $sql = "SELECT r.*, rec.nome AS recurso_nome 
                FROM reservas r
                JOIN recursos rec ON r.id_recurso = rec.id";

        $result = $conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}