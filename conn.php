<?php
$conn = new mysqli("localhost", "root", "", "cadastro_simples");

if($conn->connect_error) {
    die("Erro de conexão");
}
?>