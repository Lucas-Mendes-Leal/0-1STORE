<?php
require("connect.php");
extract($_POST);
extract($_FILES);
@session_start();
if (!empty($foto['name'])) {
    $destino = "fts/" . md5(time()) . ".jpg";
    move_uploaded_file($foto['tmp_name'], $destino);
}
$msg = "";
$destino = "fts/". md5(time()) . ".jpg";
move_uploaded_file($foto['tmp_name'],$destino);


$query = "UPDATE `tb_cliente` SET `nome` = '$nome', `email` = '$email', `saldo` = '$saldo', `dataNasc` = '$dataNasc',`tipoUsuario` = '$tipoUser'";
if (!empty($foto['name'])) {
    $query .= ", `foto` = '$destino'";
}
$query .= " WHERE `codCliente` = $codCliente";

if(mysqli_query($con,$query)){
    $msg = "Alterado com sucesso";
}else{
    $msg = "Erro ao alterar: ". $con->error;
}
$_SESSION['msg'] = $msg;
header("location:alterarUsuario.php?codCliente=$codCliente");
?>
