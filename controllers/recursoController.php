<?php
require_once __DIR__ . '/../models/recurso.php';

class RecursoController {

    public static function listar() {
        echo json_encode(Recurso::listar());
    }

    public static function buscar($id) {
        $recurso = Recurso::buscarPorId((int)$id);
        if (!$recurso) {
            http_response_code(404);
            echo json_encode(["erro" => "Recurso não encontrado"]);
            return;
        }
        echo json_encode($recurso);
    }

    public static function criar() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data || !isset($data['nome'], $data['tipo'])) {
            http_response_code(400);
            echo json_encode(["erro" => "Campos obrigatórios: nome, tipo"]);
            return;
        }
        $resposta = Recurso::criar(
            $data['nome'],
            $data['tipo'],
            (int)($data['capacidade'] ?? 1),
            $data['localizacao'] ?? '',
            $data['descricao']   ?? ''
        );
        http_response_code($resposta ? 201 : 422);
        echo json_encode($resposta ? ["sucesso" => "Recurso criado", "id" => $resposta] : ["erro" => "Erro ao criar recurso"]);
    }

    public static function atualizar($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) {
            http_response_code(400);
            echo json_encode(["erro" => "Dados inválidos"]);
            return;
        }
        $ok = Recurso::atualizar((int)$id, $data);
        http_response_code($ok ? 200 : 404);
        echo json_encode($ok ? ["sucesso" => "Recurso atualizado"] : ["erro" => "Recurso não encontrado"]);
    }
}
