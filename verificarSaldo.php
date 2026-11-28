<?php
require("connect.php");
@session_start();

if (isset($_SESSION['codUsuarioLogado'])) {
    $codCliente = $_SESSION['codUsuarioLogado'];

    $verificarSaldoQuery = "SELECT saldo FROM tb_cliente WHERE codCliente = ?";
    $verificarSaldoStmt = mysqli_prepare($con, $verificarSaldoQuery);
    mysqli_stmt_bind_param($verificarSaldoStmt, "i", $codCliente);
    mysqli_stmt_execute($verificarSaldoStmt);
    $verificarSaldoResult = mysqli_stmt_get_result($verificarSaldoStmt);

    if ($saldoRow = mysqli_fetch_assoc($verificarSaldoResult)) {
        $saldo = $saldoRow['saldo'];
        echo json_encode($saldo);
    } else {
        echo json_encode(0);  // Retorna 0 se não puder obter o saldo
    }
} else {
    echo json_encode(0);  // Retorna 0 se o usuário não estiver logado
}
?>