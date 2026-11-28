<?php
require("connect.php");

// Verifique se os parâmetros esperados estão presentes
if (isset($_POST['codCliente']) && isset($_POST['codJogo'])) {
    $codCliente = $_POST['codCliente'];
    $codJogo = $_POST['codJogo'];

    // Insira o jogo no carrinho do cliente na tabela tb_clientegame
    $query = "INSERT INTO tb_clientegame (codCliente, codGame) VALUES ($codCliente, $codJogo)";
    if (mysqli_query($con, $query)) {
        echo "Jogo adicionado ao carrinho com sucesso!";
    } else {
        echo "Erro ao adicionar jogo ao carrinho: " . mysqli_error($con);
    }
} else {
    echo "Parâmetros ausentes.";
}
?>