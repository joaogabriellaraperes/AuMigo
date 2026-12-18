<?php
session_start();
?>

<?php
require 'php/conexaoBD.php';


if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT nome, raca, idade, porte, sexo, stats FROM cachorros";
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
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

        <div class = "tabela">
                <?php while ($cachorro = $resultado->fetch_assoc()) { ?>
                <table>
                <tr>
                    <th colspan="2"><?php echo $cachorro['nome']; ?></th>
                <tr>
                    <td >Raça</td>
                    <td ><?php echo $cachorro['raca'] ?></td>
                </tr>
                <tr>
                    <td >Idade</td>
                    <td ><?php echo $cachorro['idade'] ?></td>
                </tr>
                <tr>
                    <td >Porte</td>
                    <td ><?php echo $cachorro['porte']?></td>
                </tr>
                <tr>
                    <td >Sexo</td>
                    <td ><?php echo $cachorro['sexo'] ?></td>
                </tr>
            
                </table>
                <?php } ?>
        </div>
    </div>    
</body>
</html>