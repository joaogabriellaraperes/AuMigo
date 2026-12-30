<?php
session_start();
?>

<?php
require 'php/conexaoBD.php';


if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT nome, raca, idade, porte, sexo, cachorros_id, stats FROM cachorros";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adote</title>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/form.css">
    <link rel="stylesheet" href="css/listaDog.css">
    <link rel="stylesheet" href="css/modal.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <script src="js/lista.js" defer></script>
</head>
<body>
    <div class="contentform">
        <div class="menu">
            <ul>
                <li><a class="home" href="index.php">Inicio</a></li>
                <li style="float: right;"><a class = "sobre" href="about.php">Sobre</a></li>
                <li style="float: right;"><a class = "sobre" href="cadastroDog.php">Doar um AuMigo</a></li>
                <?php

                if (isset($_SESSION["id"])) {
                ?>
                    <li style="float: right;"><a class = "login" href="logout.php">Sair</a></li>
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

                <div class="centro">
                    <div class="testando">
                        <?php while ($dog = $resultado->fetch_assoc()) { ?>
                        <div class="card">
                            <img src="img/perfilDog.png" id="cachorroPerfil">
                            <div class="container">
                                <h4 class="nomeDog"><b><?php echo $dog['nome']; ?></b></h4>
                                <p class="racaDog"><?php echo $dog['raca'] ?></p>
                            </div>

                            <div class="opcaoPerfil">
                                <button class="abrirModal">Editar</button>
                                <div class="fade hide"></div>
                                <div class= "modal hide">
                                    <div class="alterarDados">
                                        <button class="fecharModal">fechar</button>


                                        <form class="formdireita" id="formulario" method="post" action="php/solicitacaoDoacao.php">
                                            <input type="hidden" name="cachorros_id" value="<?php echo $dog['cachorros_id']; ?>">
                                            <div class = "grupoinput">
                                                <button>confirmar</button>
                                            </div>
                                            <div class = "grupoinput">
                                                <button type="button" class="fecharModal">cancelar</button>
                                            
                                            </div>
                                        </form>





                                    </div>
                                </div>
                            </div>



                        </div>
                        <?php } ?>
                    </div>
                </div>

    </div>    
</body>
</html>