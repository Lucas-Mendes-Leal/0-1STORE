<?php
    session_start();
    if(!isset($_SESSION['adm']) && $_SESSION['adm'] != true){
        header("location:logarUsuario.php");
    }
?>