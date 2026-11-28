<?php
    extract($_POST);
    require('connect.php');
    $busca = mysqli_query($con,"SELECT * FROM `tb_cliente` WHERE `email` = '$email'");
    $clientes = mysqli_query($con, "Select nome from `tb_cliente` WHERE `email` = '$email'");
    $cul = mysqli_query($con,"SELECT codCliente FROM `tb_cliente` WHERE `email` = '$email'");
    @session_start();
    $msg = "";
    $destino = "";
    if($busca -> num_rows == 1){
        $cliente = mysqli_fetch_array($busca);
        if($cliente['senha'] == md5($senha)){
            $msg = "Conectado com sucesso";
            $destino = "location:logarUsuario.php";
            $_SESSION['logado'] = true;
            if($cliente['tipoUsuario'] == 3){
                $_SESSION['adm'] = true;
            }
            if ($cul && mysqli_num_rows($cul) > 0) {
                $row = mysqli_fetch_assoc($cul);
                $_SESSION['codUsuarioLogado'] = $row['codCliente'];
            }else{
                $msg = "Erro ao logar: ". $con->error;
            }
        } else{
            $msg = "Senha incorreta";
            $destino = "location:logarUsuario.php";
        }
    } else{
        $msg = "Email invalido ou não encontrado";
        $destino = "location:logarUsuario.php";
    }
    $_SESSION['msg'] = $msg;
    header($destino);
?>