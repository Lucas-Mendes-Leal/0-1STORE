<?php
    require("connect.php");
    include("menu.php");
    $destino = "location:loja.php";
    $erros = 0;
    
    
    @session_start();
    $codCliente = $_SESSION['codUsuarioLogado'];
    $msg = "";
    $codJogo = $_POST['codJogo'];
    $consultaQuantidadeJogos = mysqli_query($con, "SELECT COUNT(*) as quantidade FROM `tb_clientegame` WHERE `codCliente` = '$codCliente' AND `codGame` = '$codJogo'");
    $resultadoQuantidadeJogos = mysqli_fetch_assoc($consultaQuantidadeJogos);
    $quantidadeJogos = $resultadoQuantidadeJogos['quantidade'];

    $consultaSaldo = mysqli_query($con,"SELECT saldo FROM `tb_cliente` WHERE `codCliente` = '$codCliente'");
    $consultaPreco = mysqli_query($con,"SELECT preco FROM `tb_game` WHERE `codGame` = '$codJogo'");
    $saldo = mysqli_fetch_assoc($consultaSaldo)['saldo'];
    $preco = mysqli_fetch_assoc($consultaPreco)['preco'];
    if($quantidadeJogos > 0){
        $erros++;
        $msg = "Você ja possui esse jogo";
    }
    if($codCliente == 0){
        $erros++;
        $msg = "É preciso de logar primeiro";
    }
    if($saldo < $preco){
        $erros++;
        $msg = "Saldo insuficiente";
    }

    if($erros == 0){
        if(mysqli_query($con,"INSERT INTO `tb_clientegame` (`codClienteGame`,`codCliente`,`codGame`)
         VALUES (NULL, '$codCliente','$codJogo');")){
            if(mysqli_query($con, "UPDATE `tb_cliente` SET `saldo` = `saldo` - $preco WHERE `codCliente` = '$codCliente'")){
                $msg= "Jogo adquirido com sucesso";
            } else {
                $msg = "Sei la ou não tem dinheiro ou o banco de dados falhou";
            }
         }
         else{
            $msg = "Erro ao adquirir produto: ". $con->error;
         }
         $_SESSION['msg'] = $msg;
    } else{
        $_SESSION['msg'] = $msg;
    }
    header("location:loja.php");
?>
