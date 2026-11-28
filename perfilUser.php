<?php
    require('connect.php');
    include('menu.php');

    $codCliente = $_SESSION['codUsuarioLogado'];
    $consultaUsuario = mysqli_query($con, "SELECT * FROM `tb_cliente` WHERE `codCliente` = $codCliente");
    $usuario = mysqli_fetch_assoc($consultaUsuario);
?>

<head>
    <link rel="stylesheet" href="estiloPerfil.css">
</head>

<body>
    <div class="oi">
    <div class="cadastro">
        <div class="imagemLado">
            <!-- Verifica se há uma foto, caso contrário, exibe uma imagem padrão -->
            <?php if($usuario['foto'] == ''): ?>
                <img src="ftsSite/usuario.png" alt="" id="preview-image2">
                <label for="idFoto" id="btFoto"><p id="lbFT">Escolher nova foto:</p></label>
            <?php else: ?>
                <img src="<?php echo $usuario['foto']; ?>" alt="" id="preview-image2">
                <label for="idFoto" id="btFoto"><p id="lbFT">Escolher nova foto:</p></label>
            <?php endif; ?>
        </div>
        <form action="alterarUsuario.act.php" method="post" enctype="multipart/form-data">
            <div class="formCadastro">
                <h1>Perfil</h1>
                <p class="mensagemAlterar">
                    <?php
                        @session_start();
                        if(isset($_SESSION['msg'])){
                            echo $_SESSION['msg'];
                            unset($_SESSION['msg']);
                        }
                    ?>
                </p>
                <p class="alterar">Nome exibido:</p>
                <input type="text" name="nome" placeholder="Seu nome:" value="<?php echo $usuario['nome']; ?>">
                <p class="alterar">Seu email:</p>
                <input type="text" name="email" placeholder="Digite o novo email:*" value="<?php echo $usuario['email']; ?>">
                <p class="alterar">Saldo: <?php echo $usuario['saldo']?></p>
                <p class="alterar">Data de Nascimento:</p>
                <input type="date" name="dataNasc" value="<?php echo $usuario['dataNasc']; ?>">
                <p class="alterar">Foto:</p>
                <input type="file" name="novaFoto" id="idFoto">
                <input type="hidden" name="codCliente" value="<?php echo $codCliente; ?>">
                <input type="submit" value="Salvar" id="btSubmit">
            </div>
        </form>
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