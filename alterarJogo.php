<?php
    require('connect.php');
    include('menu.php');

    // Verifica se o parâmetro 'codGame' foi passado na URL
    if(isset($_GET['codGame'])) {
        $codGame = $_GET['codGame'];

        // Consulta para obter os dados do jogo pelo código do jogo
        $consultaGame = mysqli_query($con, "SELECT * FROM `tb_game` WHERE `codGame` = $codGame");
        $game = mysqli_fetch_assoc($consultaGame);
    } else {
        // Redireciona para a lista de jogos se o código do jogo não for fornecido
        header("Location: listarJogos.php");
        exit();
    }
?>

<head>
    <link rel="stylesheet" href="estiloCadastroJogo.css">
</head>
<body>
    <p class="mensagemCadastro"></p>
    <div class="principal">
        <a href="listarJogos.php" id='voltar'><img src='ftsSite/home.png' id='imgVoltar'></a>
        <div id='topo'>
            <h1>Editar Jogo</h1>
            <?php
                @session_start();
                if(isset($_SESSION['msg'])){
                    echo "<p>$_SESSION[msg]</p>";
                    unset ($_SESSION['msg']);
                }
            ?>
        </div>
        <form action="alterarJogo.act.php" method="post" enctype="multipart/form-data">
            <div class="cadastro">
                <div id="titulo">
                    <input type="text" name="nome" id="nomeInput" placeholder="Nome do jogo" value="<?php echo $game['nome']; ?>">
                </div>
                <div id="imagemJogo">
                    <img src="<?php echo $game['foto']; ?>" alt="" id="preview-image">
                    <label for="idFoto"><p>Escolher imagem</p></label>
                    <input type="file" name="foto" id="idFoto">
                </div>
                <div id="descricaoJogo">
                    <p>Descrição do jogo</p>
                    <textarea name="descricao" rows="10" cols="80"><?php echo $game['descricao']; ?></textarea>
                </div>
                <div id="generos">
                    <p>Generos</p>
                    <div id="opcoes">
                        <?php
                            $generos = ['Ação', 'Aventura', 'Terror', 'Estratégia', 'Simulação', 'RPG', 'Esportes'];
                            foreach ($generos as $genero) {
                                $checked = ($game['genero'] == $genero) ? 'checked' : '';
                                echo "<p>$genero: <input type='radio' name='genero' value='$genero' $checked></p>";
                            }
                        ?>
                    </div>
                </div>
                <div id='precoJogo'>
                    <input type="text" name="preco" inputmode="numeric" pattern="[0-9]*([.][0-9]{0,2})?" title="Digite apenas números e até 2 casas decimais" placeholder="Digite o preço" value="<?php echo $game['preco']; ?>">
                </div>
                <input type="hidden" name="codGame" value="<?php echo $codGame; ?>">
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