<?php
    $codigo = $_GET['codGame'];
    require('connect.php');
    $busca = mysqli_query($con, "SELECT `foto` FROM `tb_game` where `codGame` = '$codigo'");
    $img = mysqli_fetch_assoc($busca);
    $img = implode('',$img);
    unlink($img);
    if(mysqli_query($con, "DELETE from `tb_game` WHERE `codGame` = '$codigo'")){
        echo "Excluido com sucesso";
    }
    else{
        echo "Erro ao excluir";
        echo $con->error;
    }
    ?>