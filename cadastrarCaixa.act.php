<?php
    require('connect.php');
    extract($_POST);
    extract($_FILES);
    $erros;
    $destino = "fts/". md5(time()) . ".jpg";

    @session_start();
    if (!empty($foto['name'])) {
        $destino = "fts/" . md5(time()) . ".jpg";
        move_uploaded_file($foto['tmp_name'], $destino);
    } else {
        $erros++;
        $msg .= "Você precisa selecionar uma foto. ";
    }
    $verificarNome = mysqli_query($con,"SELECT nome FROM `tb_caixa` WHERE `nome` = '$nome'");
    if($verificarNome -> num_rows > 0){
        $erros++;
        $msg = "Já existe uma caixa semelhante cadastrado";
    }

    if($nome == "" || $descricao == ""){
        $erros++;
        $msg = "É obrigatorio preencher a descrição da caixa";
    }


    if($erros == 0){
        if (mysqli_query($con, "INSERT INTO `tb_caixa` (`codCaixa`,`nome`,`preco`,`descricao`,`foto`) 
        VALUES (NULL, '$nome', '$preco', '$descricao', '$destino');")) {

            // Obter o último ID de inserção (código da caixa recém-criada)
            $codCaixa = mysqli_insert_id($con);

            // Inserir jogos associados à caixa na tb_caixagame
            if (isset($_POST['jogos_selecionados']) && !empty($_POST['jogos_selecionados'])) {
                // Loop pelos jogos selecionados
                foreach ($_POST['jogos_selecionados'] as $codGame) {
                    // Aqui, $codGame é o código do jogo
    
                    // Obter a raridade associada a este jogo do campo de select
                    $raridade = $_POST['raridade'][$codGame];
    
                    // Inserir no banco de dados usando $codGame e $raridade
                    mysqli_query($con, "INSERT INTO `tb_caixagame` (`codCaixaGame`, `codCaixa`, `codGame`, `raridade`)
                        VALUES (NULL, '$codCaixa', '$codGame', '$raridade')");
                }
            }

            // $msg = "Caixa cadastrada com sucesso";
        } 
        $_SESSION['msg'] = $msg;
    } else{
        $_SESSION['msg'] = $msg;
    }
    header("location:cadastrarCaixa.php");
?>