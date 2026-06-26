<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../controllers/reservaController.php';
require_once __DIR__ . '/../controllers/recursoController.php';
require_once __DIR__ . '/../controllers/usuarioController.php';

$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$uri = preg_replace('#^.*?/api\.php#', '', $uri);
$uri = rtrim($uri, '/') ?: '/';

// RESERVAS
if ($uri === '/reservas' && $method === 'GET')  { ReservaController::listar();  exit; }
if ($uri === '/reservas' && $method === 'POST') { ReservaController::criar();   exit; }
if (preg_match('#^/reservas/(\d+)$#', $uri, $m) && $method === 'GET') { ReservaController::buscar($m[1]); exit; }
if (preg_match('#^/reservas/(\d+)/cancelar$#', $uri, $m) && $method === 'PUT') { ReservaController::cancelar($m[1]); exit; }
if ($uri === '/disponibilidade' && $method === 'GET') { ReservaController::verificarDisponibilidade(); exit; }

// RECURSOS
if ($uri === '/recursos' && $method === 'GET')  { RecursoController::listar(); exit; }
if ($uri === '/recursos' && $method === 'POST') { RecursoController::criar();  exit; }
if (preg_match('#^/recursos/(\d+)$#', $uri, $m) && $method === 'GET') { RecursoController::buscar($m[1]);    exit; }
if (preg_match('#^/recursos/(\d+)$#', $uri, $m) && $method === 'PUT') { RecursoController::atualizar($m[1]); exit; }

// USUÁRIOS
if ($uri === '/usuarios' && $method === 'GET') { UsuarioController::listar(); exit; }
if (preg_match('#^/usuarios/(\d+)$#', $uri, $m) && $method === 'GET') { UsuarioController::buscar($m[1]);    exit; }
if (preg_match('#^/usuarios/(\d+)$#', $uri, $m) && $method === 'PUT') { UsuarioController::atualizar($m[1]); exit; }
if ($uri === '/login' && $method === 'POST') { UsuarioController::login(); exit; }

// 404
http_response_code(404);
echo json_encode(["erro" => "Rota não encontrada: [$method] $uri"]);
