<?php
require_once __DIR__ . '/../models/reserva.php';

class ReservaController {

    public static function listar() {
        $id_usuario = isset($_GET['id_usuario']) ? (int)$_GET['id_usuario'] : null;
        echo json_encode(Reserva::listar($id_usuario));
    }

    public static function buscar($id) {
        $reserva = Reserva::buscarPorId((int)$id);
        if (!$reserva) {
            http_response_code(404);
            echo json_encode(["erro" => "Reserva não encontrada"]);
            return;
        }
        echo json_encode($reserva);
    }

    public static function criar() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data || !isset($data['id_usuario'], $data['id_recurso'], $data['data'], $data['inicio'], $data['fim'])) {
            http_response_code(400);
            echo json_encode(["erro" => "Dados inválidos ou incompletos"]);
            return;
        }
        $resposta = Reserva::criar(
            (int)$data['id_usuario'],
            (int)$data['id_recurso'],
            $data['data'],
            $data['inicio'],
            $data['fim'],
            $data['observacao'] ?? ''
        );
        http_response_code(isset($resposta['erro']) ? 422 : 201);
        echo json_encode($resposta);
    }

    public static function cancelar($id) {
        $ok = Reserva::cancelar((int)$id);
        if ($ok) {
            echo json_encode(["sucesso" => "Reserva cancelada com sucesso"]);
        } else {
            http_response_code(404);
            echo json_encode(["erro" => "Reserva não encontrada ou já cancelada"]);
        }
    }

    public static function verificarDisponibilidade() {
        $id_recurso = $_GET['id_recurso'] ?? null;
        $data       = $_GET['data']       ?? null;
        $inicio     = $_GET['inicio']     ?? null;
        $fim        = $_GET['fim']        ?? null;

        if (!$id_recurso || !$data || !$inicio || !$fim) {
            http_response_code(400);
            echo json_encode(["erro" => "Parâmetros obrigatórios: id_recurso, data, inicio, fim"]);
            return;
        }

        $disponivel = Reserva::verificarDisponibilidade((int)$id_recurso, $data, $inicio, $fim);
        echo json_encode([
            "disponivel" => $disponivel,
            "mensagem"   => $disponivel
                ? "Horário disponível para reserva"
                : "Horário indisponível — já existe uma reserva neste período"
        ]);
    }
}
