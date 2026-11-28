<?php
require("connect.php");
include("menu.php");
?>

<head>
    <link rel="stylesheet" href="estiloMeusJogos.css">
</head>

<body>
    <?php
    @session_start();
    $codCliente = $_GET['codCliente'];
    $filtroSelecionado = 'Obtidos';
    // Verifica se um filtro foi selecionado
    if (isset($_GET['genero'])) {
        $filtroSelecionado = $_GET['genero'];
        $codCliente = $_GET['codCliente'];
        // Adicione a condição WHERE na consulta para filtrar por jogos obtidos ou não obtidos
        if ($filtroSelecionado == 'Obtidos') {
            $query = "SELECT g.codGame, g.nome, g.genero, g.foto, g.preco, g.descricao 
                      FROM tb_game g
                      JOIN tb_clientegame cg ON g.codGame = cg.codGame
                      WHERE cg.codCliente = '$codCliente'";
        } elseif ($filtroSelecionado == 'Não Obtidos') {
            $query = "SELECT g.codGame, g.nome, g.genero, g.foto, g.preco, g.descricao 
                      FROM tb_game g
                      WHERE g.codGame NOT IN (SELECT codGame FROM tb_clientegame WHERE codCliente = '$codCliente')";
        } else {
            // Filtro inválido, redirecionar ou exibir uma mensagem de erro, conforme necessário
        }
    } else {
        $query = "SELECT g.codGame, g.nome, g.genero, g.foto, g.preco, g.descricao 
        FROM tb_game g
        JOIN tb_clientegame cg ON g.codGame = cg.codGame
        WHERE cg.codCliente = '$codCliente'";
    }
    ?>
    <div class=meusJogos>
        <h1>Biblioteca<a href="listarUsuario.php"><img src='ftsSite/home.png'></a></h1>

        <!-- Adicione a lista suspensa para filtrar por jogos obtidos e não obtidos -->
        <form method='get' action='alterarJogosUser.php'>
        <div>
            <label for='filtro' id='selecao'>Filtrar por Jogos:</label>
            <input type="hidden" name="codCliente" value='<?php echo $codCliente; ?>'>
            <select name='genero' id='genero' onchange='this.form.submit()'>
                <option value='Obtidos' <?php echo (@$filtroSelecionado == 'Obtidos' ? 'selected' : ''); ?>>Obtidos</option>
                <option value='Não Obtidos' <?php echo (@$filtroSelecionado == 'Não Obtidos' ? 'selected' : ''); ?>>Não Obtidos</option>
            </select>
        </div>
        </form>
        

        <?php
        if (isset($filtroSelecionado)) {
            echo "<p>Filtro selecionado: $filtroSelecionado</p>";

            $jogos = mysqli_query($con, $query);

            echo "<div class='loja'>";
            while ($jogo = mysqli_fetch_array($jogos)) {
                echo "<div class='teste'>";
                echo "<p id=titulo>" . $jogo['nome'] . "</p>";
                echo "<div class='jogo'>";
                echo "<div class='info'>";
                echo "<img src='" . $jogo['foto'] . "' alt='" . $jogo['nome'] . "'>";
                echo "</div>";
                echo "<div class='overlay'>";
                echo "<p>Genero: " . $jogo['genero'] . "</p>";
                echo "<p>Descrição: " . $jogo['descricao'] . "</p>";
                echo "</div>";
                echo "</div>";
                echo "<form action='alterarJogosUser.act.php' method='post'>";
                echo "<input type='hidden' name='codCliente' value='$codCliente'>";
                echo "<input type='hidden' name='codJogo' value='" . $jogo['codGame'] . "'>";
            
                if ($filtroSelecionado == 'Obtidos') {
                    echo "<button type='submit' name='excluir' id='botaoExcluir'>Excluir</button>";
                } elseif ($filtroSelecionado == 'Não Obtidos') {
                    echo "<button type='submit' name='adicionar' id='botaoAdicionar'>Adicionar</button>";
                }
                echo "</form>";
                echo "</div>";
            }
            echo "</div>";
        } else{
            
        }
        ?>
    </div>
</body>