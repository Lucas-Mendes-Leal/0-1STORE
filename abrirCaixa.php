<?php
require("connect.php");
include("menu.php");

@session_start();
?>
<head>
    <link rel="stylesheet" href="estiloAbrir.css">
    <link rel="stylesheet" type="text/css" href="libs/slick-1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="libs/slick-1.8.1/slick/slick-theme.css"/>
</head>
<body>
    
<?php
// Verifique se o parâmetro codCaixa está presente na URL
if (isset($_GET['codCaixa'])) {
    $codCaixa = $_GET['codCaixa'];

    // Obtenha detalhes da Caixa do banco de dados
    $caixaResult = mysqli_query($con, "SELECT * FROM `tb_caixa` WHERE `codCaixa` = $codCaixa");
    $caixa = mysqli_fetch_assoc($caixaResult);

    // Obtenha a lista de jogos associados a essa caixa
    $jogosCaixaResult = mysqli_query($con, "SELECT tb_game.* FROM tb_caixagame
                                            JOIN tb_game ON tb_caixagame.codGame = tb_game.codGame
                                            WHERE tb_caixagame.codCaixa = $codCaixa");
    $jogosCaixaSlide = mysqli_query($con, "SELECT tb_game.* FROM tb_caixagame
    JOIN tb_game ON tb_caixagame.codGame = tb_game.codGame
    WHERE tb_caixagame.codCaixa = $codCaixa");


// Exiba os detalhes da caixa
    echo"<div class='sorteio'>";
    echo "<div class='caixaDetalhes' id='caixaDetalhes'>";
    echo "<h1>$caixa[nome]</h1>";
    echo "<img src='$caixa[foto]' alt='Imagem da Caixa'>";
    echo "<button id='mostrarCarousel' onclick='verificarSaldo()'>R$: $caixa[preco]</button>";
    echo '<a href="lojaCaixa.php"><img src="ftsSite/home.png"></a>';
    echo "</div>";

    $probabilidades = [
        'Comum' => 65,
        'Incomum' => 25,
        'Rara' => 9,
        'Unico' => 1
    ];
    
    // Crie um array com as imagens ponderadas
    $imagens = [];
    foreach ($probabilidades as $tipo => $probabilidade) {
        for ($i = 0; $i < $probabilidade; $i++) {
            $imagens[] = $tipo;
        }
    }
    
    // Embaralhe o array para aleatoriedade
    shuffle($imagens);

    echo "<div class='slideJogos' id='slideJogos'>";
    foreach ($imagens as $tipo) {
        echo "<div class='slideJogo' id='$tipo'>";
        echo "<p id='nome$tipo'>$tipo</p>";
        echo "<img src='ftsSite/raridade.png'>";
        echo "</div>";
    }
    echo "</div>";
    echo "</div>";
    echo "<div class='divisao'></div>";
    echo "<div class='jogoRecebido'>";
    //aqui onde deve sortear um jogo que tem na caixa com base da raridade
    echo "</div>";

    // Exiba a lista de jogos na caixa
    echo "<h1 id='separaJogos'>Jogos</h1>";
    echo "<div class='jogos'>";
    while ($jogoCaixa = mysqli_fetch_assoc($jogosCaixaResult)) {
        echo "<div class='teste'>";
        echo "<p id='titulo'>$jogoCaixa[nome]</p>";
        echo "<div class='jogo'>";
        echo "<div class='info'>";
        echo "<img src='$jogoCaixa[foto]' alt='Imagem do Jogo'>";
        echo "</div>";
        echo "<div class='overlay'>";
        echo "<p>Gênero: $jogoCaixa[genero]</p>";
        echo "<p>Descrição: $jogoCaixa[descricao]</p>";
        echo "</div>";
        echo "</div>";
        $raridadeQuery = "SELECT raridade FROM tb_caixagame WHERE codCaixa = $codCaixa AND codGame = $jogoCaixa[codGame]";
        $raridadeResult = mysqli_query($con, $raridadeQuery);
        $raridade = mysqli_fetch_assoc($raridadeResult);
        
        echo "<p class='precoJogo' id='$raridade[raridade]'>Raridade: $raridade[raridade]</p>";
        echo "</div>";
    }
    echo "</div>";
} else {
    // Redirecione para a página de listagem de caixas se o parâmetro não estiver presente
    header("Location: listarCaixa.php");
    exit();
}
?>
<script src="libs/jquery.js"></script>
<script type="text/javascript" src="libs/slick-1.8.1/slick/slick.js"></script>
<script>
    var urlParams = new URLSearchParams(window.location.search);
    var codCaixa = urlParams.get('codCaixa');
    function verificarSaldo() {
        // Chama o script PHP para verificar o saldo do usuário
        $.ajax({
            type: "POST",
            url: "verificarSaldo.php",
            dataType: "json",
            success: function (saldo) {
                // Verifica se o saldo é suficiente para abrir a caixa
                if (saldo >= <?php echo $caixa['preco']; ?>) {
                    $(document).ready(function () {
        // Esconder caixaDetalhes e mostrar slideJogos ao clicar no botão
        $('#mostrarCarousel').one('click', function () {
    // Configurar o estilo display para caixaDetalhes
    if ($('.caixaDetalhes').css('display') !== 'none') {
        $('.caixaDetalhes').css('display', 'none');
        $('#slideJogos').css('display', 'flex');
        // Definir explicitamente o estilo flex-direction como "row"
        $('#slideJogos').css('flex-direction', 'column');
        $('.divisao').css('display','flex')
    } else {
        $('.caixaDetalhes').css('display', 'flex');
        $('#slideJogos').css('display', 'none');
    }
    });

        var slideJogos = $('.slideJogos');

        slideJogos.slick({
            centerMode: true,
            arrows: false,
            centerPadding: '60px',
            slidesToShow: 3,
            autoplay: true,
            autoplaySpeed: 1,
            pauseOnHover: false,
            speed: 1,
            responsive: []
        });

        // Evento de clique no botão "mostrarCarousel"
        $('#mostrarCarousel').on('click', function () {
            // Gera um tempo aleatório entre 5 e 20 segundos
            var tempoParaParar = Math.floor(Math.random() * (10000 - 10000 + 1)) + 10000;

            // Inicia a contagem regressiva apenas após o clique no botão
            setTimeout(function () {
                // Pausa o carrossel
                slideJogos.slick('slickPause');

                // Obtém o índice do slide no centro
                var indiceSlideCentro = Math.floor(slideJogos.slick('slickCurrentSlide') + 4);

                // Obtém o tipo (raridade) do item no centro
                var tipoNoCentro = $('#slideJogos .slideJogo:eq(' + indiceSlideCentro + ')').attr('id');

                // Exibe o tipo no console (você pode modificar isso para exibi-lo onde quiser)
                console.log("Raridade no Centro: " + tipoNoCentro);

                // Chama o script PHP para obter o jogo sorteado
                $.ajax({
                    type: "POST",
                    url: "sortearJogo.php",
                    data: { raridade: tipoNoCentro, codCaixa: codCaixa },
                    dataType: "json",
                    success: function (jogo) {
                        // Exibe o jogo recebido na div 'jogoRecebido'
                        exibirJogoRecebido(jogo);
                    },
                    error: function (xhr, status, error) {
                        console.error("Erro na solicitação AJAX:", error);
                        console.log(xhr.responseText);  // Adicione esta linha para imprimir a resposta completa
                    }
                });

            }, tempoParaParar);
        });

        // Redefine a velocidade de transição durante a execução do carrossel
        slideJogos.on('beforeChange', function (event, slick, currentSlide, nextSlide) {
            var progressoTempo = slick.currentSlide / slick.slideCount;
            var novaVelocidade = 1 + progressoTempo * 990;
            slideJogos.slick('slickSetOption', 'speed', novaVelocidade, true);
        });

        function exibirJogoRecebido(jogo) {
            var jogoRecebido = $('.jogoRecebido');
            jogoRecebido.empty(); // Limpa o conteúdo anterior

            if ($.isEmptyObject(jogo)) {
                jogoRecebido.append('<p>Nenhum jogo disponível.</p>');
                var divImg = $('<div class="imgFuncoes"></div>');
                divImg.append('<a href="lojaCaixa.php"><img src="ftsSite/home.png"></a>');
                divImg.append('<a href="abrirCaixa.php?codCaixa=' + <?php echo $caixa['codCaixa']; ?> + '"><img src="ftsSite/refresh.png"></a>');
                jogoRecebido.append(divImg);
            } else {
                if (jogo.jaPossui) {
                    // O usuário já possui o jogo
                    jogoRecebido.append('<h1>Você já possui esse jogo</h1>');
                    jogoRecebido.append('<h1>Valor devolvido: R$ ' + jogo.metadeDoValor + '</h1>');
                } else {
                    // O usuário adquiriu o jogo
                    jogoRecebido.append('<h1>Possuído com sucesso!</h1>');
                }
                var divTeste = $('<div class="teste"></div>');
                divTeste.append('<p id="titulo">' + jogo.nome + '</p>');

                var divJogo = $('<div class="jogo"></div>');
                var divInfo = $('<div class="info"></div>');
                divInfo.append('<img src="' + jogo.foto + '" alt="Imagem do Jogo">');

                var divOverlay = $('<div class="overlay"></div>');
                divOverlay.append('<p>Gênero: ' + jogo.genero + '</p>');
                divOverlay.append('<p>Descrição: ' + jogo.descricao + '</p>');

                divJogo.append(divInfo);
                divJogo.append(divOverlay);

                divTeste.append(divJogo);
                divTeste.append("<p class='precoJogo' id="+jogo.raridade+">Raridade: " + jogo.raridade + "</p>");

                jogoRecebido.append(divTeste);
                var divImg = $('<div class="imgFuncoes"></div>');
                divImg.append('<a href="lojaCaixa.php"><img src="ftsSite/home.png"></a>');
                divImg.append('<a href="abrirCaixa.php?codCaixa=' + <?php echo $caixa['codCaixa']; ?> + '"><img src="ftsSite/refresh.png"></a>');
                jogoRecebido.append(divImg);
            }

            // Exibe a div jogoRecebido
            jogoRecebido.show();
        }
    });
                } else {
                    // Mostra mensagem de saldo insuficiente se o saldo não for suficiente
                    alert("Saldo insuficiente. Recarregue sua conta.");
                }
            },
            error: function (xhr, status, error) {
                console.error("Erro na solicitação AJAX:", error);
                console.log(xhr.responseText);  // Adicione esta linha para imprimir a resposta completa
            }
        });
    }
    
</script>
</body>