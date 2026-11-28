
<?php
    $codigo = $_GET['codCliente'];
    require('connect.php');
    $busca = mysqli_query($con, "SELECT `foto` FROM `tb_cliente` where `codCliente` = '$codigo'");
    $img = mysqli_fetch_assoc($busca);
    $img = implode('',$img);
    unlink($img);
    if(mysqli_query($con, "DELETE from `tb_cliente` WHERE `codCliente` = '$codigo'")){
        if(mysqli_query($con, "DELETE from `tb_clientegame` WHERE `codCliente` = '$codigo'")){
            echo "Excluído com sucesso";
        } else {
            echo "Erro ao excluir o usuário: " . $con->error;
        }
    }
    else{
        echo "Erro ao excluir";
        echo $con->error;
    }
?>