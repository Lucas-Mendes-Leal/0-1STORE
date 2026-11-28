<?php

require("connect.php");

$caixaId = $_POST['caixaId'];


$raridades = ['Comum', 'Incomum', 'Rara', 'Unico'];
$jogosSelecionados = [];

foreach ($raridades as $raridade) {
    $sqlJogoRaridade = "SELECT tb_game.*, tb_caixagame.raridade
                        FROM tb_game
                        JOIN tb_caixagame ON tb_game.codGame = tb_caixagame.codGame
                        WHERE tb_caixagame.codCaixa = " . $caixaId . "
                        AND tb_caixagame.raridade = '$raridade'
                        ORDER BY RAND()
                        LIMIT 1";

    $jogoRaridade = mysqli_query($con, $sqlJogoRaridade);

    if ($jogo = mysqli_fetch_array($jogoRaridade)) {
        $jogosSelecionados[] = $jogo;
    }
}

$output = '<div class="raridadePrincipal">';
foreach ($jogosSelecionados as $jogo) {
    $output .= '<div class="raridades">';
    $output .= '<p id="' . $jogo['raridade'] . '">' . $jogo['nome'] . '</p>';
    $output .= '<img src="' . $jogo['foto'] . '" alt="' . $jogo['nome'] . '">';
    $output .= '</div>';
}
$output .= '</div>';

// Retornar a HTML gerada para a requisição AJAX
echo $output;
?>