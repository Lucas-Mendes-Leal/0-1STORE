<?php
require("connect.php");
include("menu.php");

@session_start();

// Check if codCaixa is provided in the URL
if (isset($_GET['codCaixa'])) {
    $codCaixa = $_GET['codCaixa'];

    // Fetch Caixa details from the database
    $caixaResult = mysqli_query($con, "SELECT * FROM `tb_caixa` WHERE `codCaixa` = $codCaixa");
    $caixa = mysqli_fetch_assoc($caixaResult);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="estiloCadastroCaixa.css">
</head>

<body>
    <a href="listarCaixa.php" id='voltar'><img src='ftsSite/home.png' id='imgVoltar'></a>
    <div class="cadastro">
        <form action="alterarCaixa.act.php" method="post" enctype="multipart/form-data">
            <div class="formulario">
                <div id='topo'>
                    <h1>Alterar</h1>
                    <p class="mensagemCadastro">
                        <?php
                        if (isset($_SESSION['msg'])) {
                            echo $_SESSION['msg'];
                            unset($_SESSION['msg']);
                        }
                        ?>
                    </p>
                </div>
                <div id='divNome'>
                    <input type="text" name="nome" placeholder="Digite o nome da caixa" value="<?php echo isset($caixa['nome']) ? $caixa['nome'] : ''; ?>">
                </div>
                <div id='divImg'>
                    <label for="idFoto"><img src="<?php echo $caixa['foto'];?>" alt="" id="preview-image"></label>
                    <input type="file" name="foto" id="idFoto">
                </div>
                <div id='divDesc'>
                    <p>Descrição:</p>
                    <textarea name="descricao" rows="8" cols="80"><?php echo isset($caixa['descricao']) ? $caixa['descricao'] : ''; ?></textarea>
                </div>
                <div>
                    <p>Jogos selecionado preço</p>
                    <p class="precoTotal">Preço total: </p>
                    <p class="precoMedio">Preço médio: </p>
                </div>
                <div id='divPreco'>
                    <input type="text" name="preco" inputmode="numeric" pattern="[0-9]*([.][0-9]{0,2})?" title="Digite apenas números e até 2 casas decimais" placeholder="Digite o preço" value="<?php echo isset($caixa['preco']) ? $caixa['preco'] : ''; ?>">
                </div>
                <div id='concluir'>
                    <input type="hidden" name="codCaixa" value=<?php echo $codCaixa?>>
                    <input type="submit" value="Finalizar">
                </div>
            </div>
            <!-- Lista de seleção para jogos -->
            <div class="selecionados">
                <h1>Jogos Selecionados</h1>
                <div id="jogosSelecionadosContainer">
                    <!-- Lista de jogos selecionados será exibida aqui -->
                </div>
            </div>
            <div class="disponivel">
                <h1>Jogos Disponíveis:</h1>
                <div class="ficarJogos">
                    <?php
                    // Consulta para obter todos os jogos
                    $result = mysqli_query($con, "SELECT * FROM `tb_game`");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<label class="jogos">';
                        echo "<p id='tituloJogo'>$row[nome]</p>";
                        echo "<div id='imgBugada'>";
                        echo '<img src="' . $row['foto'] . '" alt="' . $row['nome'] . '">';
                        echo "</div>";
                        echo '<p id="generoJogo">Genero: ' . $row['genero'] . '</p>';
                        echo '<p id="generoJogo2">Preço: '.$row['preco'].'</p>';
                        echo "<input type='hidden' name='precoJogo' value='$row[preco]' id='precoJ_$row[codGame]'>";
                        
                        
                        $assocResult = mysqli_query($con, "SELECT * FROM `tb_caixagame` WHERE `codCaixa` = $codCaixa AND `codGame` = $row[codGame]");
                        $isChecked = mysqli_num_rows($assocResult) > 0;
                    
                        echo '<input type="checkbox" name="jogos_selecionados[]" value="' . $row['codGame'] . '" class="jogoCheckbox" placeholder="adicionar" ' . ($isChecked ? 'checked' : '') . '>';
                        // Dropdown para a raridade de cada jogo
                        echo '<select name="raridade[' . $row['codGame'] . ']" class="raridadeSelect" style="display:none;">';
                    
                        $raridadeResult = mysqli_query($con, "SELECT raridade FROM `tb_caixagame` WHERE `codCaixa` = $codCaixa AND `codGame` = $row[codGame]");
                        $raridadeRow = mysqli_fetch_assoc($raridadeResult);
                        $selectedRaridade = isset($raridadeRow['raridade']) ? $raridadeRow['raridade'] : ''; // Get the associated rarity
                    
                        $raridades = ['Comum', 'Incomum', 'Rara', 'Unico'];
                        foreach ($raridades as $raridade) {
                            $selected = ($raridade == $selectedRaridade) ? 'selected' : ''; // Check if the rarity matches
                            echo "<option value='$raridade' $selected>$raridade</option>";
                        }
                    
                        echo '</select>';
                    
                        echo '</label>';
                        echo '<br>';
                    }
                    ?>
            </form>
        </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>

    let precos = 0;
    const input = document.querySelector('#idFoto');

    //trocar foto
    input.addEventListener('change', function(e) {
        const tgt = e.target || window.event.srcElement;

        const files = tgt.files;
        const fr = new FileReader();

        fr.onload = function () {
            document.querySelector('#preview-image').src = fr.result;
        }

        fr.readAsDataURL(files[0]);
    });
    
    //mover jogo para selecionados quando marcado a checkbox
    function toggleJogoSelecionado(checkbox, jogoContainer) {
        const jogosSelecionadosContainer = document.getElementById('jogosSelecionadosContainer');
        const pPrecoTotal = document.querySelector('.precoTotal');
        const pPrecoMedio = document.querySelector('.precoMedio');
        const codGame = checkbox.value;

        if (checkbox.checked) {
            // Move o jogo para a lista de jogos selecionados
            jogosSelecionadosContainer.appendChild(jogoContainer);

            // Get the price from the selected game
            const precoJogo = parseFloat(document.querySelector('#precoJ_' + codGame).value);
            console.log(precoJogo)
            precos += precoJogo/2;

        } else {
            // Move o jogo de volta para a lista de jogos disponíveis
            document.querySelector('.ficarJogos').appendChild(jogoContainer);

            // Get the price from the deselected game
            const precoJogo = parseFloat(document.querySelector('#precoJ_' + codGame).value);
            console.log(precoJogo)
            precos -= precoJogo/2;
        }

        // Update the total price in the HTML
        pPrecoTotal.textContent = 'Preço total: ' + precos.toFixed(2);

        // Calculate and update the average price
        const numberOfSelectedGames = document.querySelectorAll('.jogoCheckbox:checked').length;
        const precoMedio = numberOfSelectedGames > 0 ? (precos / numberOfSelectedGames) : 0;
        pPrecoMedio.textContent = 'Preço médio: ' + precoMedio.toFixed(2);
    }


        // Adiciona um ouvinte de evento a todas as checkboxes
        const checkboxes = document.querySelectorAll('.jogoCheckbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const jogoContainer = this.parentElement; // Obtém o contêiner do jogo
                toggleJogoSelecionado(this, jogoContainer);
            });
        });
        
        document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.jogoCheckbox');

        checkboxes.forEach(checkbox => {
            const jogoContainer = checkbox.parentElement; // Obtém o contêiner do jogo

            // Verifica se a checkbox está marcada inicialmente
            if (checkbox.checked) {
                toggleJogoSelecionado(checkbox, jogoContainer);
                const select = checkbox.parentElement.querySelector('.raridadeSelect');

                if (checkbox.checked) {
                    select.style.display = 'inline-block'; // Exibe o select quando a caixa de seleção é marcada
                } else {
                    select.style.display = 'none'; // Esconde o select quando a caixa de seleção é desmarcada
                }
            }

            // Adiciona um ouvinte de evento para a mudança na checkbox
            checkbox.addEventListener('change', function () {
                toggleJogoSelecionado(this, jogoContainer);
                toggleRaridadeSelect(this);
            });
        });

        function toggleRaridadeSelect(checkbox) {
                const select = checkbox.parentElement.querySelector('.raridadeSelect');

                if (checkbox.checked) {
                    select.style.display = 'inline-block'; // Exibe o select quando a caixa de seleção é marcada
                } else {
                    select.style.display = 'none'; // Esconde o select quando a caixa de seleção é desmarcada
                }
            }
        });
    </script>
</body>
</html>