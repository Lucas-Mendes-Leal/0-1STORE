<?php
    require("connect.php");
    include("menu.php");
?>
<head>
    <link rel="stylesheet" href="estiloDepositar.css">
</head>
<body>
    <div class="corpoDeposit">
        <form action="saldo.act.php" method="post">
            <div class="formDeposit">
                <img src="ftsSite/testePreto.png" alt="">
                <h1>Depositar Saldo</h1>
                <p class="mensagem">
                    <?php
                    @session_start();
                    if(isset($_SESSION['msg'])){
                        echo $_SESSION['msg'];
                        unset ($_SESSION['msg']);
                    }
                    ?>
                </p>
                <input type="text" name="valor" inputmode="numeric" pattern="[0-9]*([.][0-9]{0,2})?" title="Digite apenas números e até 2 casas decimais" placeholder="Valor para depositar">
                <input type="text" name="senha" id="" placeholder="Confirmar Senha">
                <input type="submit" id="btConfirm" value="Confirmar">
            </div>
        </form>
    </div>
</body>