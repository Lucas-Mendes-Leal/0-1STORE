<?php
    require('connect.php');
    extract($_POST);
    extract($_FILES);
    $erros;
    $destino = "fts/". md5(time()) . ".jpg";

    @session_start();
    $msg = "";
    if (!empty($foto['name'])) {
        // Se um arquivo foi enviado, processa a foto
        $destino = "fts/" . md5(time()) . ".jpg";
        move_uploaded_file($foto['tmp_name'], $destino);
    } else {
        // Se nenhum arquivo foi enviado, incrementa os erros e define uma mensagem
        $erros++;
        $msg .= "Você precisa selecionar uma foto. ";
    }
    $verificarNome = mysqli_query($con,"SELECT nome FROM `tb_game` WHERE `nome` = '$nome'");
    if($verificarNome -> num_rows > 0){
        $erros++;
        $msg = "Já existe um jogo semelhante cadastrado";
    }
    if($nome == "" || $descricao == ""){
        $erros++;
        $msg = "É obrigatorio preencher o nome é descrição do jogo";
    }
    // if(!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $preco)){
    //     $erros++;
    //     $msg = "O preço deve ser um número com até 10 dígitos inteiros e até 2 dígitos decimais. ";
    // }



    if($erros == 0){
        if(mysqli_query($con,"INSERT INTO `tb_game` (`codGame`,`nome`,`genero`,`foto`,`preco`,`descricao`)
         VALUES (NULL, '$nome','$genero','$destino','$preco','$descricao');")){
            $msg= "Jogo cadastrado com Sucesso";
         }
         else{
            $msg = "Erro ao cadastrar: ". $con->error;
         }
         $_SESSION['msg'] = $msg;
    } else{
        $_SESSION['msg'] = $msg;
    }
    header("location:cadastrarJogo.php");
?>