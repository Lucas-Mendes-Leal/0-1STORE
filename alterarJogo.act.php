<?php
require("connect.php");
extract($_POST);
extract($_FILES);
$destino = "fts/". md5(time()) . ".jpg";
@session_start();
$msg = "";
move_uploaded_file($foto['tmp_name'],$destino);
$query = "UPDATE `tb_game` SET `nome` = '$nome', `genero` = '$genero', `preco` = '$preco', `descricao` = '$descricao'";
if (!empty($foto['name'])) {
    $query .= ", `foto` = '$destino'";
}
$query .= " WHERE `codGame` = $codGame";

if(mysqli_query($con,$query)){
    $msg = "Alterado com sucesso";
}else{
    $msg = "Erro ao alterar: ". $con->error;
}
$_SESSION['msg'] = $msg;
header("location:alterarJogo.php?codGame=$codGame");
?>