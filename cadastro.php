<?php

    session_start();

?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adote</title>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/form.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <script src="js/script.js" defer></script>
</head>
<body>
    <div class="contentform">
        <div class="menu">
            <ul>
                <li><a class="home" href="index.php">Inicio</a></li>
                <li style="float: right;"><a class = "sobre" href="about.php">Sobre</a></li>
                <?php

                if (isset($_SESSION["id"])) {
                ?>
                    <li style="float: right;"><a class = "loginMenu" href="perfil.php">Perfil</a></li>
                <?php
                }
                else{
                ?>
                    <li style="float: right;"><a class = "loginMenu" href="login.html">Login</a></li>
                <?php
                }
                ?>
            </ul>
        </div>
        <div class = "teste">

            <div class = "formesquerda">

            </div>

            <form class="formdireita" id="formulario" method="post" action="php/cadastro.php">
                <div class="login">
                    <div class = "grupoinput">
                        <span class = "tag"><label for="formNome" >Seu Nome Completo</label></span>
                        <input type="text" name="formNome" id="formNome" placeholder="Ex:Falling in Reverse..." required>
                    </div>
                    <div class = "grupoinput">
                        <span class = "tag"><label for="formTel" >Seu Telefone</label></span>
                        <input type="tel" name="formTel"  id="formTel" placeholder="Ex:(xx) xxxxx-xxxx..." pattern="\([0-9]{2}\) [0-9]{5}-[0-9]{4}" required >
                    </div>
                    <div class = "grupoinput">
                        <span class = "tag"><label for="formCPF">Seu CPF</label></span>
                        <input type="tel" name="formCPF" id="formCPF" placeholder="Ex:xxx-xxx-xxx-xx..." pattern="[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2}" required>
                    </div>
                    <div class = "grupoinput">
                        <span class = "tag"><label for="formEmail">Seu Email</label></span>
                        <input type="email" name="formEmail" id="formEmail" placeholder="Ex:AuMigo@gmail.com..." required>
                    </div>
                    <div class = "grupoinput">
                        <span class = "tag"><label for="formSenha">Sua Senha</label></span>
                        <input type="password" name="formSenha" id="formSenha" placeholder="" required>
                    </div>
                    <div class="grupoinput">
                        <input type="submit" id="formEnviar" value="Enviar">
                    </div>
                </div>
            </form>

        </div>
    </div>

</body>
</html>