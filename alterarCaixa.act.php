<?php
    require('connect.php');
    @session_start();

    // Verifica se o formulário foi submetido
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        extract($_POST);
        extract($_FILES);
        $erros = 0;
        $msg = '';

        // Verifica se uma nova foto foi enviada
        if (!empty($foto['name'])) {
            $destino = "fts/" . md5(time()) . ".jpg";
            move_uploaded_file($foto['tmp_name'], $destino);
        }

        // Verifica se o nome já existe (exceto para a caixa atual)
        $verificarNome = mysqli_query($con, "SELECT nome FROM `tb_caixa` WHERE `nome` = '$nome' AND `codCaixa` != $codCaixa");
        if ($verificarNome->num_rows > 0) {
            $erros++;
            $msg = "Já existe uma caixa semelhante cadastrada";
        }

        // Verifica se os campos obrigatórios foram preenchidos
        if ($nome == "" || $descricao == "") {
            $erros++;
            $msg = "É obrigatório preencher a descrição da caixa";
        }

        if ($erros == 0) {
            // Atualiza as informações da caixa no banco de dados
            $query = "UPDATE `tb_caixa` SET `nome` = '$nome', `preco` = '$preco', `descricao` = '$descricao'";
            if (!empty($foto['name'])) {
                $query .= ", `foto` = '$destino'";
            }
            $query .= " WHERE `codCaixa` = $codCaixa";

            if (mysqli_query($con, $query)) {
                // Remove os jogos associados a esta caixa antes de inserir os novos
                mysqli_query($con, "DELETE FROM `tb_caixagame` WHERE `codCaixa` = $codCaixa");

                // Insere os jogos associados à caixa na tb_caixagame
                if (isset($_POST['jogos_selecionados']) && !empty($_POST['jogos_selecionados'])) {
                    foreach ($_POST['jogos_selecionados'] as $codGame) {
                        $raridade = $_POST['raridade'][$codGame];
                        mysqli_query($con, "INSERT INTO `tb_caixagame` (`codCaixaGame`, `codCaixa`, `codGame`, `raridade`)
                            VALUES (NULL, '$codCaixa', '$codGame', '$raridade')");
                    }
                }

                $_SESSION['msg'] = "Caixa alterada com sucesso";
            } else {
                $_SESSION['msg'] = "Erro ao atualizar a caixa";
            }
        } else {
            $_SESSION['msg'] = $msg;
        }
    } else {
        $_SESSION['msg'] = "Acesso inválido ao script";
    }

    header("location:alterarCaixa.php?codCaixa=$codCaixa");
?>