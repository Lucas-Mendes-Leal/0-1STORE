<?php
    require('connect.php');
    extract($_POST);
    extract($_FILES);
    $erros;
    $saldo = 0;
    $tipoUser = 0;
    $destino = "fts/". md5(time()) . ".jpg";
    @session_start();

    $msg = "";
    move_uploaded_file($foto['tmp_name'],$destino);
    $senhaConferida = md5($senhaConfirmar);
    if(md5($senha) != md5($senhaConfirmar)){
        $erros++;
        $msg = "As duas senhas estão diferentes";
    }
    if($nome == "" || $email == ""||$senha == ""||$dataNasc == ""){
        $erros++;
        $msg = "Todos os campos com * tem que ser obrigatoriamente preenchido";
    }

    $verificarEmail = mysqli_query($con, "Select nome from `tb_cliente` WHERE `email` = '$email'");
    if(mysqli_num_rows($verificarEmail) > 0){
        $erros++;
        $msg = "Já existe esse email cadastrado";
    }

    if($erros == 0){
        if(mysqli_query($con,"INSERT INTO `tb_cliente` (`codCliente`,`nome`,`email`,`senha`,`dataNasc`,`foto`,`saldo`,`tipoUsuario`) 
        VALUES (NULL, '$nome', '$email', '$senhaConferida', '$dataNasc', '$destino', '$saldo', '$tipoUser');")){
            $msg = "Cadastrado com sucesso";
        } else{
            $msg = "Erro ao cadastrar: ". $con->error;
        }
        $_SESSION['msg'] = $msg;
    } else{
        $_SESSION['msg'] = $msg;
    }
    header("location:cadastroUsuario.php");
?>