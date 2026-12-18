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
    <link rel="stylesheet" href="css/about.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <script src="js/aboutScript.js" defer></script>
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
    <div class="about">
        <div class="aboutEsquerda">
            <h1 id="about">Quem somos?</h1>
            <h2 id="aboutInfo">O AuMigo é uma iniciativa que busca facilitar a adoção de cachorros por meio de uma plataforma online, aproximando animais que precisam de um lar de pessoas interessadas em adotá-los. Além disso, o projeto também busca incentivar a doação e promover a adoção responsável, contribuindo para que mais cães tenham a oportunidade de encontrar um novo lar.</h2>
                <img class="icons" id="htmlIcon" src="img/html.png">
                <img class="icons" id="cssIcon"  src="img/css.png">
                <img class="icons" id="jsIcon" src="img/Js.png">
        </div>
        <div class="aboutDireita">
            <h1 id="tituloAbout">Tecnologias</h1>
            <h2 id="infoAbout"></h2>
        </div>
    </div>
    <div class="eu">
        <h1 id="tituloEu">Sobre o desenvolvedor</h1>
        <h2 id="textoEu">Meu nome é João Gabriel e sou estudante de Análise e Desenvolvimento de Sistemas na PUCPR. O AuMigo foi desenvolvido como parte de uma atividade acadêmica de Programação Web, com o objetivo de colocar em prática os conhecimentos adquiridos em HTML, CSS e JavaScript.</h2>
        <h2 id="textoEu">Durante o desenvolvimento, busquei explorar os recursos dessas tecnologias para criar uma plataforma organizada, funcional e visualmente agradável, aprimorando minhas habilidades em desenvolvimento front-end.</h2>
    </div>
</body>
</html>