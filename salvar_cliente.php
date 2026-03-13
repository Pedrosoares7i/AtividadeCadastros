<?php
include("conn.php");

$nome = $_POST["nome"];
$email = $_POST["email"];
$cidade = $_POST["cidade"];

$sql = "insert into cliente (nome, email, cidade)
                values('$nome', '$email', '$cidade')";

if ($conn->query($sql) === TRUE) {
    echo "Cliente cadastrado com sucesso! <br><a href='cliente.html'>Voltar</a></br>";
} else {
    echo "Erro ao cadastrar.";
}
?>