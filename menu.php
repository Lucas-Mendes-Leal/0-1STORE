<?php
    include('head.php');
    ?>
<body>

    <div class="menuTopo">
        <div class="topo">
                <div class="marca">
                    <!-- <a target="#"href="#"> -->
                    <?php
                        require('connect.php');
                        @session_start();

                        if (isset($_SESSION['logado']) && $_SESSION['logado'] == true) {
                            // Consulta para obter o caminho da foto
                            $codUsuario = $_SESSION['codUsuarioLogado'];
                            $result = mysqli_query($con, "SELECT foto FROM tb_cliente WHERE codCliente = $codUsuario");

                            if ($result) {
                                // Verifica se há resultados
                                if ($row = mysqli_fetch_assoc($result)) {
                                    $caminhoFoto = $row['foto'];
                                    echo "<img src=$caminhoFoto class='riot'>";
                                } else {
                                    // Se não houver resultado, exibe uma imagem padrão
                                    echo "<img src='ftsSite/usuario.png' class='riot'>";
                                }
                            } else {
                                // Trate o erro na consulta, se necessário
                                echo "Erro na consulta: " . mysqli_error($con);
                            }
                        } else {
                            echo "<img src='ftsSite/usuario.png' class='riot'>";
                        }
                    ?>
                    <?php
                        require('connect.php');
                        @session_start();
                        $consultaUsuario = @mysqli_query($con, "SELECT nome, saldo FROM `tb_cliente` WHERE `codCliente` = '$codUsuario'");
                        $dadosUsuario = mysqli_fetch_assoc($consultaUsuario);
                        if(isset($_SESSION['logado']) && $_SESSION['logado'] == true){
                            echo "<ul class='menuSecreto'>";
                            echo "<a href=perfilUser.php><li>Nome do Usuario: " . $dadosUsuario['nome'] . "</li></a>";
                            echo "<a href='saldo.php'><li>Saldo atual: " . $dadosUsuario['saldo'] . "/ Depositar saldo"."</li></a>";
                            echo "<a href='meusJogos.php'><li>Meus jogos</li></a>";
                                if(isset($_SESSION['adm']) && $_SESSION['adm'] = true){
                                    echo "<a href='listarUsuario.php'><li>Listar Usuario</li></a>";
                                    echo "<a href='cadastrarJogo.php'><li>Cadastrar Jogo</li></a>";
                                    echo "<a href='listarJogos.php'><li>Listar Jogos</li></a>";
                                    echo "<a href='cadastrarCaixa.php'><li>Cadastrar caixa</li></a>";
                                    echo "<a href='listarCaixa.php'><li>Listar Caixas</li></a>";
                                } 
                            echo "</ul>";
                        }
                    ?>
                    
 
                    <!-- </a> -->
                    <a target="#" href="#">
                    <img class="logo" src="ftsSite/teste2.png" alt="logo">
                    </a>
                    <div>
                        
                    </div>
                </div>
            </div>
            <div class="menu">
                <ul class="menup">
                    <a href="home.php"><li>Home</li></a>
                    <a href="loja.php"><li>Loja</li></a>
                    <a href="lojaCaixa.php"><li>Caixas</li></a>
                    <a href="cadastroUsuario.php"><li>cadastrar</li></a>
                    <?php
                    @session_start();
                    if(isset($_SESSION['logado']) && $_SESSION['logado'] == true){
                        echo "<a href=\"logoff.php\" class=sairLogado><li>Sair</li></a>";
                    } else{
                        echo "<a href=\"logarUsuario.php\"><li>Entrar</li></a>";
                    }
                    ?>
                </ul>
            <!-- <div class="searchbox" >
                <input type="text" class="search-txt" id="search-txt" >
                <a href="#" class="search-lupa">
                    <img src="ftsSite/lupa.svg" alt="lupa" height="20" width="20">
                </a>
            </div> -->
            <div class="burguer">
                <div id="linha1"></div>
                <div id="linha2"></div>
                <div id="linha3"></div>
            </div>
        </div>
    </div>
    <div class="fantasma">
        
        </div>
    <script src="script.js"></script>
</body>
