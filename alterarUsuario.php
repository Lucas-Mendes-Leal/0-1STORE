<?php
    require('connect.php');
    include('menu.php');

    // Verifica se o parâmetro 'codCliente' foi passado na URL
    if(isset($_GET['codCliente'])) {
        $codCliente = $_GET['codCliente'];

        // Consulta para obter os dados do usuário pelo código do cliente
        $consultaUsuario = mysqli_query($con, "SELECT * FROM `tb_cliente` WHERE `codCliente` = $codCliente");
        $usuario = mysqli_fetch_assoc($consultaUsuario);
    } else {
        // Redireciona para a lista de usuários se o código do cliente não for fornecido
        header("Location: listarUsuario.php");
        exit();
    }
?>

<head>
    <link rel="stylesheet" href="estiloAlterarUsuario.css">
</head>

<body>
    <div class="cadastro">
        <div class="imagemLado">
            <!-- Verifica se há uma foto, caso contrário, exibe uma imagem padrão -->

                <img src="<?php echo $usuario['foto']; ?>" alt="" id="preview-image2">
        </div>
        <form action="alterarUsuario.act.php" method="post" enctype="multipart/form-data">
            <div class="formCadastro">
                <h1>Alterar Cliente</h1>
                <p>Para alterar as informações do cliente: <?php echo $usuario['nome'];?>, preencha os campos abaixo:</p>
                <p class="mensagemAlterar">
                    <?php
                        @session_start();
                        if(isset($_SESSION['msg'])){
                            echo $_SESSION['msg'];
                            unset($_SESSION['msg']);
                        }
                    ?>
                </p>
                <p class="alterar">Nome:</p>
                <input type="text" name="nome" placeholder="Digite o novo nome:*" value="<?php echo $usuario['nome']; ?>">
                <p class="alterar">Email:</p>
                <input type="text" name="email" placeholder="Digite o novo email:*" value="<?php echo $usuario['email']; ?>">
                <p class="alterar">Saldo:</p>
                <input type="text" name="saldo" placeholder="Digite o novo saldo:*" value="<?php echo $usuario['saldo']; ?>">
                <?php
                if($usuario['tipoUsuario'] == 3){
                    echo "<p class='alterar'>Tipo usuario:</p>";
                    echo "<div>";
                    echo "<p>Comum: <input type='radio' name='tipoUser' value='1'></p>";
                    echo "<p>Admin: <input type='radio' name='tipoUser' value='3' checked></p>";
                    echo "</div>";
                } else{
                    echo "<p class='alterar'>Tipo usuario:</p>";
                    echo "<div>";
                    echo "<p>Comum: <input type='radio' name='tipoUser' value='1'checked></p>";
                    echo "<p>Admin: <input type='radio' name='tipoUser' value='3'></p>";
                    echo "</div>";
                }
                ?>
                <p class="alterar">Data de Nascimento:</p>
                <input type="date" name="dataNasc" value="<?php echo $usuario['dataNasc']; ?>">
                <p class="alterar">Foto:</p>
                <img src="<?php echo $usuario['foto']; ?>" alt="" id="preview-image">
                <label for="idFoto" id="btFoto"><p id="lbFT">Escolher nova foto:</p></label>
                <input type="file" name="foto" id="idFoto">
                <input type="hidden" name="codCliente" value="<?php echo $codCliente; ?>">
                <input type="submit" value="Finalizar" id="btSubmit">
                <a href="listarUsuario.php" id="irLogin"><li>Voltar Listar</li></a>
            </div>
        </form>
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