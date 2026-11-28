<?php
    require("connect.php");
    $erros = 0;
    $destino = "";

    @session_start();
    $codCliente = $_SESSION['codUsuarioLogado'];
    $msg = "";
    $valor = $_POST['valor'];
    $senha = $_POST['senha'];

    $consultaSenha = mysqli_query($con, "SELECT senha FROM `tb_cliente` WHERE `codCliente` = '$codCliente'");
    if ($consultaSenha && mysqli_num_rows($consultaSenha) > 0) {
        $dadosUsuario = mysqli_fetch_assoc($consultaSenha);
        $senhaBanco = $dadosUsuario['senha'];
    }
    if($valor > 1000){
        $erros++;
        $msg = "O valor depositado não pode ser exuberante";
        $destino = "location:saldo.php";
    }

    if($senhaBanco != md5($senha)){
        $erros++;
        $msg = "A senha não convergem com o usuario cadastrado";
        $destino = "location:saldo.php";
    }
    if($erros == 0){
        if(mysqli_query($con, "UPDATE `tb_cliente` SET `saldo` = `saldo` + $valor WHERE `codCliente` = '$codCliente'")){
            $msg = $valor;
            $destino = "location:saldo.php";
        } else{
            $msg = "Erro ao depositar: ". $con->error;
            $destino = "location:saldo.php";
        }
        $_SESSION['msg'] = $msg;
    }
    $_SESSION['msg'] = $msg;
    header($destino);
?>