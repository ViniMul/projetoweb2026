<?php
require_once "config/conexao.php";

$conn = Conexao::conectar();

if ($conn) {
    echo " Conexão com sistema_reserva OK!";
} else {
    echo " Erro na conexão";
}
?>