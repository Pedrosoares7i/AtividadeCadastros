<?php
include("conn.php");

$nome = $_POST["nome"];
$preco = $_POST["preço"];
$quantidade = $_POST["quantidade"];

$sql = "insert into produto (nome, preco, quantidade)
                    values('$nome', '$preco', '$quantidade')";

if ($conn->query($sql) === TRUE) {
    echo "Produto cadastrado com sucesso! <br><a href='produto.html'>Voltar</a></br>"
} else {
    echo "Erro ao cadastrar.";
}

?>