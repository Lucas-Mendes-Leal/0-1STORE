<?php
    include('menu.php');
?>
<head>
    <link rel="stylesheet" href="estiloLogar.css">
</head>
<body>


    <div class="logar-se">
        <div class="imagemLado">
            <img src="ftsSite/logo.png" alt="" id="preview-image2">
        </div>
        <form action="logarUsuario.act.php" method="post" enctype="multipart/form-data">
            <div class ="formLogin">
            <h1>Bem-vindo à 0&1Store</h1>
                <p>Para se logar-se, por favor, preencha as informações abaixo:</p>
                <p class="mensagemCadastro">
                    <?php
                    @session_start();
                    if(isset($_SESSION['msg'])){
                        echo $_SESSION['msg'];
                        unset ($_SESSION['msg']);
                    }
                    ?>
                </p>
                <p>Email</p>
                <input type="text" name="email" placeholder="Inserir Email:">
                <p>Senha</p>
                <input type="text" name="senha" placeholder="Inserir Senha:">
                <input type="submit" value="Finalizar" id="btSubmit">
            <a href="cadastroUsuario.php" id="irLogin"><li>Cadastrar-se</li></a>
        </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>