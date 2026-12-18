<?php

    session_start();

?>


 <?php

if (!isset($_SESSION["id"])) {
    header("Location: login.html");
    exit;
}
    ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuMigo</title>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/form.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <script src="js/scriptDoar.js" defer></script>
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

        <div class = "teste">

            <div class = "formesquerda">

            </div>

            <form class="formdireita" id="formulario" method="post" action="php/salvarCachorro.php">
                <div class = "grupoinput">
                    <span class = "tag"><label for="formNomedog" >Nome Do Cachorro</label></span>
                    <input type="text" name="formNomedog" id="formNomedog" placeholder="Ex:Bolinha..." required>
                </div>
                <div class = "grupoinput">
                    <span class = "tag"><label for="formRaca" >Raça Do Cachorro</label></span>
                    <input type="text" name="formRaca"  id="formRaca" placeholder="">
                </div>
                <div class = "grupoinput">
                    <span class = "tag"><label for="formIdade">Idade Do Cachorro</label></span>
                    <input type="number" min="0"  max="25" step="1"  name="formIdade" id="formIdade" >
                </div>
                <div class = "grupoinput">
                    <span class = "tag"><label for="formPorte">Porte Do Cachorro</label></span>
                    <select id="formPorte" name="formPorte">
                    <option value="Pequeno">Pequeno</option>
                    <option value="Medio">Medio</option>
                    <option value="Grande">Grande</option>
                    </select>
                </div>
                <div class = "grupoinput">
                    <span class = "tag"><label for="formSexo">Sexo Do Cachorro</label></span>
                    <select id="formSexo" name="formSexo">
                    <option value="Masculino">Masculino</option>
                    <option value="Feminino">Feminino</option>
                    </select>
                </div>
                <div class="grupoinput">
                    <input type="submit" id="formEnviar" value="Enviar">
                </div>
            </form>

        </div>

</body>
</html>