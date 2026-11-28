<?php

 if(!$con = @mysqli_connect('localhost','root','','bd_01store')){
    echo "Erro ao se conectar com o banco de dados";
 }
mysqli_query($con, "SET NAMES utf8");

?>



