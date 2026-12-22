<?php

    session_start();

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuMigo</title>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/4.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css">
    <script src="js/homeScript.js" defer></script>
</head>
<body>
    <div class="menu">
        <ul>
            <li><a class="home" href="index.php">Inicio</a></li>
            <li style="float: right;"><a class = "sobre" href="about.php">Sobre</a></li>
            <?php

            if (isset($_SESSION["id"])) {
            ?>
                <li style="float: right;"><a class = "login" href="perfil.php">Perfil</a></li>
            <?php
            }
            else{
            ?>
                <li style="float: right;"><a class = "login" href="login.html">Login</a></li>
            <?php
            }
            ?>
        </ul>
    </div>

    <div class="content">
        <div class="conteiner">
            <div class="conteinerEsquerda">
                <h2 id = "slogan1">Todo cão merece um lar</h2>
                <h2 id = "slogan2">Todo lar merece um AuMigo</h2>
                <h3 id="textinho">Por trás de cada focinho existe uma história esperando por um novo começo. Que tal fazer parte dela?</h3>
                <a class = "adote" href="listarCachorro.php">Adote um AuMigo</a>
            </div>
            <div class = "conteinerDireita">
                <h1 id="nomesite">AuMigo</h1>
                <img id="cachorros" src="img/cachorros.png">
            </div>
        </div>
        <div class="conteinerIcons">
            <div class="conteinerMeio">
                <div class="icon">
                    <div id="coracao" class="texto">
                        <i class="fi fi-sr-heart-partner-handshake"></i>
                        <h2 class="iconTexto">Adoção consciente</h2>            
                    </div>
                    <div id="buscar" class="texto">
                        <i class="fi fi-sr-search-heart"></i>
                        <h2 class="iconTexto">Busca facilitada</h2>
                    </div>
                    <div id="casa" class="texto">
                        <i class="fi fi-sr-home-heart"></i>
                        <h2 class="iconTexto">Novos lares</h2>
                    </div>
                    
                </div>
            </div>
        </div>
        <div class="conteiner">
            <div class="conteinerEsquerda">
                <img id="cachorros2" src="img/cachorros.png">
            </div>
            <div class="conteinerDireita">
                <div class="textoHome">
                    <h1 id="tituloHome">Titulo</h1>
                    <h2 id="textoHome">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</h2>
                </div>
            </div>
            <div class="conteinerEsquerda">
                <div class="textoHome">
                    <h1 id="tituloHome">Um caminho para um novo lar</h1>
                    <h2 id="textoHome">O processo de adoção é simples e feito com responsabilidade. Conheça os cães disponíveis, escolha aquele que despertou seu interesse e entre em contato para iniciar o processo. Após a avaliação e aprovação, é só preparar o novo lar para receber seu mais novo companheiro!</h2>
                </div>
            </div>
            <div class="conteinerDireita">
                <img id="cachorros2" src="img/cachorros.png">
            </div>

        </div>
    </div>
</body>
</html>