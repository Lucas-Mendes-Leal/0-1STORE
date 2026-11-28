<?php
    require('connect.php');
    include('menu.php');
?>

<head>
    <link rel="stylesheet" href="estiloListarUsuario.css">
</head>

<body>
    <form method="post" action="">
        <label for="buscar" id="search-label">
            <input type="text" id="search" name="search" placeholder="Pesquisar Usuario">
            <img src="ftsSite/lupa.svg" alt="" id="search-icon">
        </label>
        <a href="listarUsuario.php"><img src="ftsSite/refresh.png" alt="" id='refresh'></a>
        <input type="submit" value="Buscar" id="buscar">
    </form>
    <?php
        // Se o formulário de pesquisa foi enviado
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
            $searchTerm = $_POST['search'];

            $clientes = mysqli_query($con, "SELECT * FROM `tb_cliente` WHERE nome LIKE '%$searchTerm%'");
        } else {
            $clientes = mysqli_query($con, "SELECT * FROM `tb_cliente`");
        }

        echo "<div class=pessoas>";
        while ($cliente = mysqli_fetch_array($clientes)) {
            echo "<div class=pessoa>";
            echo "<ul>";
            echo "<div class='exibirCod'>";
            echo "<p>CodUser:</p>";
            echo "<li>$cliente[codCliente]</li>";
            echo "</div>";
            if ($cliente['foto'] == '') {
                echo "<li><img src=ftsSite/usuario.png></li>";
            } else {
                echo "<li><img src=$cliente[foto]></li>";
            }
            echo "<div>";
            echo "<p>Nome Usuario:</p>";
            echo "<li> $cliente[nome]</li>";
            echo "</div>";
            echo "<div>";
            echo "<p>Email Usuario:</p>";
            echo "<li>$cliente[email]</li>";
            echo "</div>";
            echo "<div>";
            echo "<p>Data de Nascimento:</p>";
            echo "<li>$cliente[dataNasc]</li>";
            echo "</div>";
            echo "<div>";
            echo "<p>Saldo Usuario:</p>";
            echo "<li>$cliente[saldo]</li>";
            echo "</div>";
            if ($cliente['tipoUsuario'] == 3) {
                echo "<div>";
                echo "<p>Tipo Usuario:</p>";
                echo "<li>Administrador</li>";
                echo "</div>";
            } else {
                echo "<div>";
                echo "<p>Tipo Usuario:</p>";
                echo "<li>Cliente</li>";
                echo "</div>";
            }
            echo "<div class='funcao'>";
            echo "<li>";
            echo "<a href=javascript:excluir($cliente[codCliente])><img src=ftsSite/borracha.png></a>";
            echo "<a href=alterarUsuario.php?codCliente=$cliente[codCliente]><img src=ftsSite/alterar.png alt=></a>";
            echo "<a href=alterarJogosUser.php?codCliente=$cliente[codCliente]><img src=ftsSite/jogos.png alt=></a>";
            echo "</li>";
            echo "</div>";
            echo "</ul>";
            echo "</div>";
        }
        echo "</div>";
    ?>

    <script>
        function excluir($codCliente) {
            opcao = confirm("Deseja excluir o registro " + $codCliente + "?");
            if (opcao == true) {
                $.ajax({
                    type: "get",
                    url: "excluir.php?codCliente=" + $codCliente,
                    success: function (response) {
                        location.reload();
                    }
                });
            }
        }
    </script>
</body>