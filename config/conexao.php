<?php
class Conexao {
    public static function conectar() {
        $conn = new mysqli("localhost", "root", "", "sistema_reserva");

        if ($conn->connect_error) {
            die("Erro na conexão: " . $conn->connect_error);
        }

        return $conn;
    }
}