<?php
require_once __DIR__ . '/../controllers/reservaController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($uri == "/reservas" && $method == "GET") {
    ReservaController::listar();
    exit;
}

if ($uri == "/reservas" && $method == "POST") {
    ReservaController::criar();
    exit;
}

// fallback
echo json_encode(["erro" => "Rota não encontrada"]);