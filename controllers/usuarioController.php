<?php
require_once __DIR__ . '/../models/usuario.php';

class UsuarioController {

    public static function listar() {
        echo json_encode(Usuario::listar());
    }

    public static function buscar($id) {
        $usuario = Usuario::buscarPorId((int)$id);
        if (!$usuario) {
            http_response_code(404);
            echo json_encode(["erro" => "Usuário não encontrado"]);
            return;
        }
        echo json_encode($usuario);
    }

    public static function login() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data || !isset($data['email'], $data['senha'])) {
            http_response_code(400);
            echo json_encode(["erro" => "E-mail e senha são obrigatórios"]);
            return;
        }
        $usuario = Usuario::login($data['email'], $data['senha']);
        if ($usuario) {
            echo json_encode([
                "sucesso" => "Login realizado com sucesso",
                "id"      => $usuario['id'],
                "nome"    => $usuario['nome'],
                "email"   => $usuario['email'],
                "cargo"   => $usuario['cargo']
            ]);
        } else {
            http_response_code(401);
            echo json_encode(["erro" => "E-mail ou senha incorretos"]);
        }
    }

    public static function atualizar($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) {
            http_response_code(400);
            echo json_encode(["erro" => "Dados inválidos"]);
            return;
        }
        $resposta = Usuario::atualizar(
            (int)$id,
            $data['nome']         ?? '',
            $data['email']        ?? '',
            $data['cargo']        ?? '',
            $data['departamento'] ?? ''
        );
        http_response_code($resposta ? 200 : 400);
        echo json_encode($resposta ? ["sucesso" => "Dados atualizados"] : ["erro" => "Erro ao atualizar"]);
    }
}
