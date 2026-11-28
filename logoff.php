<?php
    session_start();
    $_SESSION['logado'];
    session_destroy();
    header("location:logarUsuario.php");
?>