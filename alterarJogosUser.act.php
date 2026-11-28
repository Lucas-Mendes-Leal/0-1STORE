<?php
    require("connect.php");
    @session_start();

    // Verifica se o formulário foi enviado
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $codCliente = $_POST['codCliente'];
        $codJogo = $_POST['codJogo'];

        if (isset($_POST['excluir'])) {
            // Lógica para excluir o jogo
            $sqlExcluir = mysqli_query($con, "DELETE FROM `tb_clientegame` WHERE `codCliente` = '$codCliente' AND `codGame` = '$codJogo'");

            if ($sqlExcluir) {
                $msg = "Jogo removido com sucesso";
            } else {
                $msg = "Erro ao remover jogo: " . mysqli_error($con);
            }

        } elseif (isset($_POST['adicionar'])) {
            // Lógica para adicionar o jogo
            $sqlAdicionar = mysqli_query($con, "INSERT INTO `tb_clientegame` (`codClienteGame`,`codCliente`,`codGame`)
                VALUES (NULL, '$codCliente','$codJogo')");

            if ($sqlAdicionar) {
                $msg = "Jogo adicionado com sucesso";
            } else {
                $msg = "Erro ao adquirir jogo: " . mysqli_error($con);
            }
        }
    }
    header("location: alterarJogosUser.php?codCliente=$codCliente");
?>