<?php
    require("connect.php");
    include("menu.php");
?>
<head>
    <link rel="stylesheet" href="estiloListaCaixa.css">
</head>
<body>
    <form method="post" action="">
        <label for="buscar" id="search-label">
            <input type="text" id="search" name="search" placeholder="Pesquisar Caixa">
            <img src="ftsSite/lupa.svg" alt="" id="search-icon">
        </label>
        <a href="listarCaixa.php"><img src="ftsSite/refresh.png" alt="" id='refresh'></a>
        <input type="submit" value="Buscar" id="buscar">
    </form>
    <div class="caixas">
        <?php
        // Se o formulário de pesquisa foi enviado
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
            $searchTerm = $_POST['search'];
            $caixas = mysqli_query($con, "SELECT * FROM `tb_caixa` WHERE nome LIKE '%$searchTerm%'");
        } else {
            $caixas = mysqli_query($con, "SELECT * FROM `tb_caixa`");
        }

        while ($caixa = mysqli_fetch_array($caixas)) {
            echo "<div class='caixa'>";
            echo "<h1>Caixa Codigo: $caixa[codCaixa]</h1>";
            echo "<div class='infoCaixa'>";
            echo "<div class='exibirCod'>";
            echo "<P>Nome: $caixa[nome]</P>";
            echo "<li>";
            echo "<a href='javascript:excluir($caixa[codCaixa])'><img src='ftsSite/borracha.png'></a>";
            echo "<a href='alterarCaixa.php?codCaixa=$caixa[codCaixa]'><img src='ftsSite/alterar.png' alt=''></a>";
            echo "</li>";
            echo "</div>";

            echo "<div>";
            if ($caixa['foto'] == '') {
                echo "<img src='ftsSite/default-image.jpg'>";
            } else {
                echo "<img src='$caixa[foto]'>";
            }
            echo "</div>";

            echo "<div>";
            echo "<p id='desc'>Descrição:</p>";
            echo "<p>$caixa[descricao]</p>";
            echo "</div>";

            echo "<div>";
            echo "<p>Preco:</p>";
            echo "<p>$caixa[preco]</p>";
            echo "</div>";
            echo "</div>";
            // Listar jogos da caixa
            $codCaixa = $caixa['codCaixa'];
            $jogosDaCaixa = mysqli_query($con, "SELECT tb_game.nome, tb_game.foto, tb_caixagame.raridade
            FROM tb_caixagame
            JOIN tb_game ON tb_caixagame.codGame = tb_game.codGame
            WHERE tb_caixagame.codCaixa = $codCaixa");
        
            echo "<h1 id='titulo'>Jogos na Caixa</h1>";
            echo "<div class='jogosCaixa'>";
            while ($jogoDaCaixa = mysqli_fetch_array($jogosDaCaixa)) {
                echo "<div class='jogoCaixa'>";
                echo "<div>";
                echo "<li>$jogoDaCaixa[nome]</li>";
                echo "</div>";
                echo "<div>";
                echo "<img src='".$jogoDaCaixa['foto']."'>";
                echo "</div>";
                echo "<div id='$jogoDaCaixa[raridade]'>";
                echo "<li>$jogoDaCaixa[raridade]</li>";
                echo "</div>";
                echo "</div>";
            }
            echo "</div>";
            echo "</div>";
        }
        ?>
    </div>
    
    <script>
        
        function excluir($codCaixa) {
            opcao = confirm("Deseja excluir o registro " + $codCaixa + "?");
            if (opcao == true) {
                $.ajax({
                    type: "get",
                    url: "excluirCaixa.php?codCaixa=" + $codCaixa,
                    success: function (response) {
                        location.reload();
                    }
                });
            }
        }
    </script>
</body>