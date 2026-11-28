<?php
    require("connect.php");
    include("menu.php");
?>
<head>
    <link rel="stylesheet" href="estiloHome.css">
</head>
<body>
    <div class='principal'>
        <img src="ftsSite/logo2.png" alt="LogoTipo">
        <p>Seja muito bem-vindo à 0&1Store, o seu portal de eleição para explorar e adquirir os jogos mais emocionantes da atualidade. Somos muito mais do que uma simples plataforma de vendas; somos a experiência definitiva para os verdadeiros entusiastas de jogos online.</p>
        <a href="logarUsuario.php"><p>Entrar</p></a>
    </div>
    <div class="apresentarJogos">
        <h1>Venha conferir nosso catálogo de jogos</h1>
        <p>São mais de 150 jogos disponíveis à sua escolha. Navegue entre seus gêneros preferidos e defina seu próprio estilo de jogo</p>
        <?php
        $query = "SELECT * FROM `tb_game` ORDER BY RAND() LIMIT 3";
        $jogos = mysqli_query($con,$query);
        echo "<div class='jogos'>";
        while($jogo = mysqli_fetch_array($jogos)){
            echo "<div class='jogo'>";
            echo "<div class='imgJogo'>";
            echo "<span></span>";
            echo "<span></span>";
            echo "<span></span>";
            echo "<span></span>";
            echo "<img src='" . $jogo['foto'] . "' alt='" . $jogo['nome'] . "'>";
            echo "<div class='overlay'>";
            echo "<p>Genero: " . $jogo['genero'] . "</p>";
            echo "<p>Descrição: </p>";
            echo "<p id=descricao> " . $jogo['descricao'] . "</p>";
            echo "</div>";
            echo "</div>";
            echo "<p id=titulo>" . $jogo['nome'] . "</p>";
            echo "</div>";
        }
        echo "</div>";
        ?>
    </div>
    <div class="apresentarCaixas">
    <h1>Confira nosso sistema de caixas</h1>
    <p>Compre caixas, e tenhas chances de receber jogos incriveis por um preço mais barato. Em caso de receber jogos já adquiridos retornara 50% do valor da caixa para seu saldo</p>
        <div class="formaCaixa">
            <?php
            $query = "SELECT * FROM `tb_caixa` ORDER BY RAND() LIMIT 1";
            $caixas = mysqli_query($con, $query);

            while ($caixa = mysqli_fetch_array($caixas)) {
                echo "<div class='caixa' data-id='" . $caixa['codCaixa'] . "'>";
                echo "<p>" . $caixa['nome'] . "</p>";
                echo "<img src='" . $caixa['foto'] . "' alt='" . $caixa['nome'] . "'>";
                echo "</div>";

                $raridades = ['Comum', 'Incomum', 'Rara', 'Unico', 'OutraRaridade'];  // Substitua 'OutraRaridade' com o nome real da sua quinta raridade
                $jogosSelecionados = [];

                foreach ($raridades as $raridade) {
                    $sqlJogoRaridade = "SELECT tb_game.*, tb_caixagame.raridade
                                        FROM tb_game
                                        JOIN tb_caixagame ON tb_game.codGame = tb_caixagame.codGame
                                        WHERE tb_caixagame.codCaixa = " . $caixa['codCaixa'] . "
                                        AND tb_caixagame.raridade = '$raridade'
                                        ORDER BY RAND()
                                        LIMIT 1";

                    $jogoRaridade = mysqli_query($con, $sqlJogoRaridade);

                    if ($jogo = mysqli_fetch_array($jogoRaridade)) {
                        $jogosSelecionados[] = $jogo;
                    }
                }
                echo "<div class='raridadePrincipal'>";
                foreach ($jogosSelecionados as $jogo) {
                    echo "<div class='raridades'>";
                    echo "<p id='" . $jogo['raridade'] . "'>" . $jogo['nome'] . "</p>";
                    echo "<img src='" . $jogo['foto'] . "' alt='" . $jogo['nome'] . "'>";
                    echo "</div>";
                }
                echo "</div>";
            }
            ?>
        </div>
        <div class='explicarRaridade'>
            <p>Chance por Raridade</p>
            <div class='explicarCor'>

                <div>
                    <div></div>
                    <p>Comum: 65%</p>
                </div>
                <div>
                    <div></div>
                    <p>Incomum: 25%</p>
                </div>
                <div>
                    <div></div>
                    <p>Raro: 9%</p>
                </div>
                <div>
                    <div></div>
                    <p>Unico: 1%</p>
                </div>
            </div>
            
        </div>
</div>
    <script src="libs/jquery.js"></script>
    <script type="text/javascript" src="libs/slick-1.8.1/slick/slick.js"></script>
    <script>
    $(document).ready(function() {
        $('.caixa').on('click', function() {
            var caixaId = $(this).data('id');
            
            $.ajax({
                type: 'POST',
                url: 'atualizar_jogos.php',  
                data: { caixaId: caixaId },
                success: function(response) {
                    $('.raridadePrincipal').html(response);
                },
                error: function(error) {
                    console.error('Erro na requisição AJAX:', error);
                }
            });
        });
    });
</script>
</body>