<?php
    require("connect.php");
    include("menu.php");
?>
<head>
    <link rel="stylesheet" href="estiloLojaCaixa.css">
</head>
<body>
    <form method="post" action="">
        <label for="buscar" id="search-label">
            <input type="text" id="search" name="search" placeholder="Pesquisar Caixa">
            <img src="ftsSite/lupa.svg" alt="" id="search-icon">
        </label>
        <a href="lojaCaixa.php"><img src="ftsSite/refresh.png" alt="" id='refresh'></a>
        <input type="submit" value="Buscar" id="buscar">
    </form>
    <img src="" alt="">
    <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
            $searchTerm = $_POST['search'];
            $caixas = mysqli_query($con, "SELECT * FROM `tb_caixa` WHERE nome LIKE '%$searchTerm%'");
        } else {
            $caixas = mysqli_query($con, "SELECT * FROM `tb_caixa`");
        }
        echo "<h1 id='caixasDisp'>Caixas disponiveis</h1>";
        echo "<divs class='caixas'>";
        while($caixa = mysqli_fetch_array($caixas)){
            echo "<div class='caixa'>";
            echo "<div>";
            echo "<img src='$caixa[foto]'>";
            echo "</div>";
            echo "<div class='preco'>";
            echo "<a href='abrirCaixa.php?codCaixa=$caixa[codCaixa]'><p>R$ $caixa[preco]</p></a>";
            echo "</div>";
            echo "<div class='nome'>";
            echo "<p>$caixa[nome]</p>";
            echo "</div>";
            echo "<div class='menor'>";
            echo "</div>";
            echo "</div>";
        }
        echo "</divs>";
    ?>
</body>