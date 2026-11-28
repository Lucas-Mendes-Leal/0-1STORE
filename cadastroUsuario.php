<?php
    include('menu.php');
?>
<head>
    <link rel="stylesheet" href="estiloCadastroUsuario.css">
</head>

<body>
    <div class="cadastro">
        <div class="imagemLado">
            <img src="ftsSite/logo.png" alt="" id="preview-image2">
        </div>
        <form action="cadastroUsuario.act.php" method="post" enctype="multipart/form-data">
            <div class="formCadastro">
                <h1>Bem-vindo à 0&1Store</h1>
                <p>Para se cadastrar, por favor, preencha as informações abaixo:</p>
                <p class="mensagemCadastro">
                    <?php
                    @session_start();
                    if(isset($_SESSION['msg'])){
                        echo $_SESSION['msg'];
                        unset ($_SESSION['msg']);
                    }
                    ?>
                </p>
                <input type="text" name="nome" placeholder="Nome:*">
                <input type="text" name="email" placeholder="Email:*">
                <input type="text" name="senha" placeholder="Senha:*">
                <input type="text" name="senhaConfirmar" placeholder="Confirmar Senha*">
                <p>Data de Nascimento:</p>
                <input type="date" name="dataNasc">
                <p>Foto:</p>
                <?php
                    
                ?>
                <img src="ftsSite/usuario.png" alt="" id="preview-image">
                <label for="idFoto" id="btFoto"><p id="lbFT">Escolher foto:</p></label>
                <input type="file" name="foto" id="idFoto">
                <input type="submit" value="Finalizar" id="btSubmit">
        </form>
            <a href="logarUsuario.php"id="irLogin"><li>Logar-se</li></a>
        </div>
        
    </div>
    <script>
        var fotoSelecionada = document.getElementById('preview-image2');
        const input = document.querySelector('#idFoto');
        input.addEventListener('change', function(e) {
            const tgt = e.target || window.event.srcElement;
        
        const files = tgt.files;
        const fr = new FileReader();
        
        fr.onload = function () {
            document.querySelector('#preview-image').src = fr.result;
            document.querySelector('#preview-image2').src = fr.result;
            fotoSelecionada.classList.add('fotoSelecionada');
        }
        
        fr.readAsDataURL(files[0]);
        });
    </script>
</body>