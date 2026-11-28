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
$pesquisa = isset($_POST['search']) ? $_POST['search'] : null;
var_dump($pesquisa);
?>
<head>
    <link rel="stylesheet" href="estiloLoja.css">
</head>
<body>
<form method="get" action="">
    <label for="buscar" id="search-label">
        <input type="text" id="search" name="search" placeholder="Pesquisar Caixa">
        <img src="ftsSite/lupa.svg" alt="" id="search-icon">
    </label>
    <a href="lojaCaixa.php"><img src="ftsSite/refresh.png" alt="" id='refresh'></a>
    <input type="submit" value="Buscar" id="buscar">
</form>

<div class="generos" id='acao'>
    <h1>Pesquisados</h1>

    <?php
    @session_start();

    // Verifica se o parâmetro de pesquisa está presente
        $searchTerm = @mysqli_real_escape_string($con, $_GET['search']);
        if($pesquisa != ""){
            $searchTerm = $pesquisa;
        }

        // Modifica a consulta SQL para pesquisar pelo nome
        $jogos = mysqli_query($con, "SELECT * FROM `tb_game` WHERE nome LIKE '%$searchTerm%'");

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
    ?>
</div>
</body>