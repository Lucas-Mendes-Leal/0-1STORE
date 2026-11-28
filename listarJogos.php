<?php
require("connect.php");
include("menu.php");
?>
<head>
    <link rel="stylesheet" href="estiloListarJogos.css">
</head>
<body>
    <form method="post" action="">
        <label for="buscar" id="search-label">
            <input type="text" id="search" name="search" placeholder="Pesquisar Jogo">
            <img src="ftsSite/lupa.svg" alt="" id="search-icon">
        </label>
        <a href="listarJogos.php"><img src="ftsSite/refresh.png" alt="" id='refresh'></a>
        <input type="submit" value="Buscar" id="buscar">
    </form>
    <?php
    @session_start();

    // Verifica se a pesquisa foi realizada
    if(isset($_POST['search'])) {
        $termoPesquisa = $_POST['search'];
        $query = "SELECT * FROM `tb_game` WHERE `nome` LIKE '%$termoPesquisa%'";
    } else {
        // Caso não haja pesquisa, lista todos os jogos
        $query = "SELECT * FROM `tb_game`";
    }
    
    $jogos = mysqli_query($con, $query);

    echo "<div class='listar'>";
    while ($jogo = mysqli_fetch_array($jogos)){
        echo "<div class='teste'>";
        echo "<img src='" . $jogo['foto'] . "' alt='" . $jogo['nome'] . "'>";
        echo "<div class='jogo'>";
        echo "<p id=titulo>" . $jogo['nome'] . "</p>";
        echo "<div id='descricao'>";
        echo "<p id='tituloDesc'>Descrição</p>";
        echo "<p>$jogo[descricao]</p>";
        echo "</div>";
        echo "<div id='codigoJogo'>";
        echo "<p>Codigo: </p>";
        echo "<p>$jogo[codGame]</p>";
        echo "</div>";
        echo "<div id='genero'>";
        echo "<p>Genero: </p>";
        echo "<p>$jogo[genero]</p>";
        echo "</div>";
        echo "<div id='preco'>";
        echo "<p>Preço: </p>";
        echo "<p>$jogo[preco]</p>";
        echo "</div>";
        echo "<div id='funcao'>";
        echo "<a href=javascript:excluir($jogo[codGame])><img src=ftsSite/borracha.png></a>";
        echo "<a href=alterarJogo.php?codGame=$jogo[codGame]><img src=ftsSite/alterar.png alt=></a>";
        echo "</div>";
        echo "</div>";
        echo "</div>";
    }
    echo "</div>";
    ?>



    <script>
        function excluir($codGame) {
            opcao = confirm("Deseja excluir o registro " + $codGame + "?");
            if (opcao == true) {
                $.ajax({
                    type: "get",
                    url: "excluirJogo.php?codGame=" + $codGame,
                    success: function (response) {
                        location.reload();
                    }
                });
            }
        }
    </script>
</body>