<?php
    @session_start();
    $mensagemJS = '';

    // Se a mensagem estiver presente, armazene-a em uma variável JavaScript
    if(isset($_SESSION['msg'])){
        $mensagemJS = "var mensagem = '{$_SESSION['msg']}';";
        unset($_SESSION['msg']);
    }
?>
<?php
    require("connect.php");
    include("menu.php");
?>

<head>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estiloLoja.css">
    <script>
        // Executar código JavaScript após o carregamento da página
        window.onload = function() {
            <?php echo $mensagemJS; ?>
            
            // Se houver uma mensagem, exibir um alerta
            if (mensagem) {
                alert(mensagem);
            }
        }
    </script>
</head>
<body>
    <form action="pesquisarJogos.php" method="post"id='pesquisa'>
        <label for="buscar" id="search-label">
            <input type="text" id="search" name="search" placeholder="Pesquisar Jogo">
            <img src="ftsSite/lupa.svg" alt="" id="search-icon">
        </label>
        <a href="loja.php"><img src="ftsSite/refresh.png" alt="" id='refresh'></a>
        <input type="submit" value="Buscar" id="buscar">
    </form>
        <ul class='navegar'>
            <a href="#acao"><li>Ação</li></a>
            <a href="#aventura"><li>Aventura</li></a>
            <a href="#terror"><li>Terror</li></a>
            <a href="#estrategia"><li>Estrategia</li></a>
            <a href="#simulacao"><li>Simulação</li></a>
            <a href="#RPG"><li>RPG</li></a>
            <a href="#esportes"><li>Esportes</li></a>

        </ul>
    <div class="generos" id='acao'>
        <h1>Ação</h1>
        <?php
            exibirJogosPorGenero($con, "Ação");
        ?>
    </div>
    <div class="generos" id='aventura'>
        <h1>Aventura</h1>
        <?php
            exibirJogosPorGenero($con, "Aventura");
        ?>
    </div>
    <div class="generos" id='terror'>
        <h1>Terror</h1>
        <?php
            exibirJogosPorGenero($con, "Terror");
        ?>
    </div>
    <div class="generos" id='estrategia'>
        <h1>Estrategia</h1>
        <?php
            exibirJogosPorGenero($con, "Estrategia");
        ?>
    </div>
    <div class="generos" id='simulacao'>
        <h1>Simulação</h1>
        <?php
            exibirJogosPorGenero($con, "Simulação");
        ?>
    </div>
    <div class="generos" id='RPG'>
        <h1>RPG</h1>
        <?php
            exibirJogosPorGenero($con, "RPG");
        ?>
    </div>
    <div class="generos" id='esportes'>
        <h1>Esportes</h1>
        <p class="mensagemCadastro">
        <?php
            exibirJogosPorGenero($con, "Esportes");
        ?>
    </div>
<?php


function exibirJogosPorGenero($con, $genero) {
    @session_start();
    $jogos = mysqli_query($con, "SELECT * FROM `tb_game` WHERE `genero` = '$genero' ORDER BY RAND()");

    echo "<div class='loja'>";
    while ($jogo = mysqli_fetch_array($jogos)){
        echo "<div class='teste'>";
        echo "<p id=titulo>" . $jogo['nome'] . "</p>";
        echo "<div class='jogo'>";
        echo "<div class='info'>";
        echo "<img src='" . $jogo['foto'] . "' alt='" . $jogo['nome'] . "'>";
        echo "</div>";
        echo "<div class='overlay'>";
        echo "<p>Genero: " . $jogo['genero'] . "</p>";
        echo "<p>Descrição: </p>";
        echo "<p id=descricao> " . $jogo['descricao'] . "</p>";
        echo "</div>";
        // Adicione mais informações conforme necessário
        echo "</div>";
        echo "<form action=loja.act.php method=post>";
        echo "<input type='hidden' name='codJogo' value='" . $jogo['codGame'] . "'>";
        echo "<button type='submit' id='botaoCompra'>Comprar - R$".$jogo['preco']."</button>";
        echo "</form>";
        echo "</div>";
    }
    echo "</div>";
}

?>

<script>
const navegar = document.querySelector(".navegar");
const navegarLink = document.querySelectorAll('.navegar a[href^="#"]');
function getDistanceFromTheTop(element) {
    const id = element.hash;
    return document.querySelector(id).offsetTop;
}
function scrollToSection(event){
    event.preventDefault();
    const distanceFromTheTop = getDistanceFromTheTop(this) - 90;
    nativeScroll(distanceFromTheTop);
}
function nativeScroll(distanceFromTheTop){
    window.scroll({
        top: distanceFromTheTop,
        behavior: "smooth",
    });
}

navegarLink.forEach((link) => {
    link.addEventListener("click", scrollToSection);
});

</script>
</body>