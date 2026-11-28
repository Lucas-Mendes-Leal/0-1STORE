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
        $codCliente = $_SESSION['codUsuarioLogado'];
        $generoSelecionado = 'Todos';

        // Verifica se um gênero foi selecionado
        if(isset($_GET['genero'])) {
            $generoSelecionado = $_GET['genero'];
            // Adicione a condição WHERE na consulta para filtrar por gênero
            $query = "SELECT g.codGame, g.nome, g.genero, g.foto, g.preco, g.descricao FROM tb_game g
            JOIN tb_clientegame cg ON g.codGame = cg.codGame
            WHERE cg.codCliente = '$codCliente'";

            if ($generoSelecionado != 'Todos') {
                $query .= " AND g.genero = '$generoSelecionado'";
            }
        } else {
            // Consulta padrão sem filtro de gênero
            $query = "SELECT g.codGame, g.nome, g.genero, g.foto, g.preco, g.descricao FROM tb_game g
            JOIN tb_clientegame cg ON g.codGame = cg.codGame
            WHERE cg.codCliente = '$codCliente'";
        }

        $jogos = mysqli_query($con, $query);

        echo "<div class=meusJogos>";
        echo "<h1>Biblioteca</h1>";

        // Adicione a lista suspensa para filtrar por gênero com uma chamada de JavaScript
        echo "<form method='get'>";
        echo "<div>";
        echo "<label for='genero' id=selecao'>Filtrar por Gênero:</label>";
        echo "<select name='genero' id='genero' onchange='this.form.submit()'>";

        // Verifica se o gênero selecionado é "Todos" e adiciona o atributo 'selected' se for o caso
        echo "<option value='Todos' ".($generoSelecionado == 'Todos' ? 'selected' : '').">Todos</option>";
        echo "<option value='Ação'".($generoSelecionado == 'Ação' ? 'selected' : '').">Ação</option>";
        echo "<option value='Aventura'".($generoSelecionado == 'Aventura' ? 'selected' : '').">Aventura</option>";
        echo "<option value='Terror'".($generoSelecionado == 'Terror' ? 'selected' : '').">Terror</option>";
        echo "<option value='Estratégia'".($generoSelecionado == 'Estratégia' ? 'selected' : '').">Estratégia</option>";
        echo "<option value='Simulação'".($generoSelecionado == 'Simulação' ? 'selected' : '').">Simulação</option>";
        echo "<option value='RPG'".($generoSelecionado == 'RPG' ? 'selected' : '').">RPG</option>";
        echo "<option value='Esportes'".($generoSelecionado == 'Esportes' ? 'selected' : '').">Esportes</option>";
        echo "</select>";
        echo "</div>";
        // Não é mais necessário o botão de envio
        // echo "<input type='submit' value='Filtrar' id='enviar'>";
        echo "</form>";
        if(@$generoSelecionado == ""){
            echo "<p>Genero selecionado: Todos</p>";
        }else{
            echo "<p>Genero selecionado: $generoSelecionado</p>";
        }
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
            echo "<button type='submit' id='botaoCompra'>Jogar</button>";
            echo "</div>";
        }
        echo "</div>";
        echo "</div>";
    ?>
</body>