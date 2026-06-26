<?php
class Conexao {
    public static function conectar(): mysqli {
        $conn = new mysqli("localhost", "root", "", "sistema_reserva");
        $conn->set_charset("utf8mb4");

        if ($conn->connect_error) {
            die("Erro na conexão: " . $conn->connect_error);
        }

        return $conn;
    }
}
