
<?php
    $codigo = $_GET['codCaixa'];
    require('connect.php');
    $busca = mysqli_query($con, "SELECT `foto` FROM `tb_caixa` where `codCaixa` = '$codigo'");
    $img = mysqli_fetch_assoc($busca);
    $img = implode('',$img);
    unlink($img);
    if(mysqli_query($con, "DELETE from `tb_caixa` WHERE `codCaixa` = '$codigo'")){
        if(mysqli_query($con, "DELETE from `tb_caixagame` WHERE `codCaixa` = '$codigo'")){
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