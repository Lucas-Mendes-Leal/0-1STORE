<?php
require("connect.php");
@session_start();

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    // Recebe os parâmetros da requisição AJAX
    $raridade = $_POST['raridade'];
    $codCaixa = $_POST['codCaixa'];

    // Obtenha o preço diretamente da caixa usando $codCaixa
    $precoCaixaQuery = "SELECT preco FROM tb_caixa WHERE codCaixa = ?";
    $precoCaixaStmt = mysqli_prepare($con, $precoCaixaQuery);
    mysqli_stmt_bind_param($precoCaixaStmt, "i", $codCaixa);
    mysqli_stmt_execute($precoCaixaStmt);
    $precoCaixaResult = mysqli_stmt_get_result($precoCaixaStmt);

    // Verifique se obteve o preço com sucesso
    if ($precoCaixaRow = mysqli_fetch_assoc($precoCaixaResult)) {
        $precoCaixa = $precoCaixaRow['preco'];
    } else {
        // Se não obteve o preço, defina um valor padrão ou maneje a situação conforme necessário
        $precoCaixa = 0;
        // Aqui você pode adicionar um tratamento adicional se necessário
    }

    // Consulta para obter um jogo aleatório com a raridade especificada
    $query = "SELECT tb_game.*, tb_caixagame.raridade 
              FROM tb_caixagame
              JOIN tb_game ON tb_caixagame.codGame = tb_game.codGame
              WHERE tb_caixagame.codCaixa = ? AND tb_caixagame.raridade = ?
              ORDER BY RAND()
              LIMIT 1";

    $stmt = mysqli_prepare($con, $query);

    // Verifique se a preparação da consulta foi bem-sucedida
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "is", $codCaixa, $raridade);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($jogo = mysqli_fetch_assoc($result)) {
            $codCliente = $_SESSION['codUsuarioLogado'];
            $codJogo = $jogo['codGame'];

            // Verifica se o cliente já possui o jogo
            $verificarJogoQuery = "SELECT * FROM tb_clientegame WHERE codCliente = ? AND codGame = ?";
            $verificarJogoStmt = mysqli_prepare($con, $verificarJogoQuery);
            mysqli_stmt_bind_param($verificarJogoStmt, "ii", $codCliente, $codJogo);
            mysqli_stmt_execute($verificarJogoStmt);
            $verificarJogoResult = mysqli_stmt_get_result($verificarJogoStmt);

            // Atualiza o saldo do cliente
            $reduzirSaldo = "UPDATE tb_cliente SET saldo = saldo - ? WHERE codCliente = ?";
            $reduzirSaldoStmt = mysqli_prepare($con, $reduzirSaldo);
            mysqli_stmt_bind_param($reduzirSaldoStmt, "di", $precoCaixa, $codCliente);
            mysqli_stmt_execute($reduzirSaldoStmt);

            if ($jogoExistente = mysqli_fetch_assoc($verificarJogoResult)) {
                // Se o cliente já possui o jogo, atualiza o saldo
                $metadeDoValor = $precoCaixa / 2;
                $atualizarSaldoQuery = "UPDATE tb_cliente SET saldo = saldo + ? WHERE codCliente = ?";
                $atualizarSaldoStmt = mysqli_prepare($con, $atualizarSaldoQuery);
                mysqli_stmt_bind_param($atualizarSaldoStmt, "di", $metadeDoValor, $codCliente);
                mysqli_stmt_execute($atualizarSaldoStmt);

                $jogo['jaPossui'] = true;
                $jogo['metadeDoValor'] = $metadeDoValor;
            } else {
                // Se o cliente não possui o jogo, insere na tabela tb_clientegame
                $inserirJogoQuery = "INSERT INTO tb_clientegame (codCliente, codGame) VALUES (?, ?)";
                $inserirJogoStmt = mysqli_prepare($con, $inserirJogoQuery);
                mysqli_stmt_bind_param($inserirJogoStmt, "ii", $codCliente, $codJogo);
                mysqli_stmt_execute($inserirJogoStmt);

                $jogo['jaPossui'] = false;
            }

            // Ajusta a resposta JSON para incluir a raridade
            $jogo['raridade'] = $raridade;

            echo json_encode($jogo);
        } else {
            echo json_encode([]);
        }

        mysqli_stmt_close($stmt);  // Fecha a declaração após o uso
    } else {
        echo json_encode([]);
    }

    mysqli_close($con);
} else {
    http_response_code(403);
    echo "Acesso proibido";
}
?>