<?php
    require("connect.php");
    include('menu.php');
?>
<head>
    <link rel="stylesheet" href="estiloCadastroJogo.css">
</head>
<body>
    <p class="mensagemCadastro">
    </p>
    <div class="principal">
    <div id='topo'>
        <h1>Novo Jogo</h1>
        <?php
            @session_start();
            if(isset($_SESSION['msg'])){
                echo "<p>$_SESSION[msg]</p>";
                unset ($_SESSION['msg']);
            }
            ?>
    </div>
    <form action="cadastrarJogo.act.php" method="post" enctype="multipart/form-data">
            <div class="cadastro">
                <div id="titulo">
                    <input type="text" name="nome" id="nomeInput" placeholder="Nome do jogo">
                </div>
                <div id="imagemJogo">
                    <!-- <p>Foto: </p> -->
                    <img src="" alt="" id="preview-image">
                    <label for="idFoto"><p>Escolher imagem</p></label>
                    <input type="file" name="foto" id="idFoto">
                </div>
                <div id="descricaoJogo">
                <p>Descrição do jogo</p>
                <textarea name="descricao" rows="10" cols="80"></textarea>
                </div>
                <div id="generos">
                    <p>Generos</p>
                    <div id="opcoes">
                        <p>Ação: <input type="radio" name="genero" value="Ação" checked></p>
                        <p>Aventura: <input type="radio" name="genero" value="Aventura"> </p>
                        <p>Terror: <input type="radio" name="genero" value="Terror"></p>
                        <p>Estratégia: <input type="radio" name="genero" value="Estratégia"></p>
                        <p>Simulação: <input type="radio" name="genero" value="Simulação"></p>
                        <p>RPG: <input type="radio" name="genero" value="RPG"></p>
                        <p>Esportes: <input type="radio" name="genero" value="Esportes"></p>
                    </div>
                </div>
                <div id='precoJogo'>
                    <input type="text" name="preco" inputmode="numeric" pattern="[0-9]*([.][0-9]{0,2})?" title="Digite apenas números e até 2 casas decimais" placeholder="Digite o preço">
                </div>
                <div id="enviar">
                    <input type="submit" value="Finalizar">
                </div>
        </div>
        </form>
    </div>
    <script>
        const input = document.querySelector('#idFoto');
        input.addEventListener('change', function(e) {
            const tgt = e.target || window.event.srcElement;
        
        const files = tgt.files;
        const fr = new FileReader();
        
        fr.onload = function () {
            document.querySelector('#preview-image').src = fr.result;
        }
        
        fr.readAsDataURL(files[0]);
        });
    </script>
</body>