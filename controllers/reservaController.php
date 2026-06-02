<?php
require_once __DIR__ . '/../models/reserva.php';

class ReservaController {

    public static function criar() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            echo json_encode(["erro" => "Dados inválidos"]);
            return;
        }

        $resposta = Reserva::criar(
            $data['id_usuario'],
            $data['id_recurso'],
            $data['data'],
            $data['inicio'],
            $data['fim']
        );

        echo json_encode($resposta);
    }

    public static function listar() {
        $reservas = Reserva::listar();
        echo json_encode($reservas);
    }
}