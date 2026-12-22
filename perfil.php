
<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

require 'php/conexaoBD.php';

$id = $_SESSION["id"];

$sql = "SELECT nome, email, CPF, Tel FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();


$sqlDog = "SELECT * FROM cachorros WHERE usuario_id = ?";
$stmtDog = $conn->prepare($sqlDog);
$stmtDog->bind_param("i", $id);
$stmtDog->execute();

$resultadoDog = $stmtDog->get_result();



?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuMigo</title>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/perfil.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <script src="js/perfil.js" defer></script>
</head>
<body>
    <div class="menu">
        <ul>
            <li><a class="home" href="index.php">Inicio</a></li>
            <li style="float: right;"><a class = "sobre" href="about.php">Sobre</a></li>
            <li style="float: right;"><a class = "login" href="php/logout.php">Sair</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="conteinerPerfil">
            <div class="conteinerEsquerdaPerfil">
                <div class="fotoPerfil">
                    <img src="img/perfilDog.png" id="fotoPerfil">
                    <div class="nomePerfil">
                        <h1 id="nomePerfil"><?php echo $usuario['nome']; ?></h1>
                        <h3 id="emailPerfil"><?php echo $usuario['email']; ?></h3>
                    </div>
                </div>
            </div>
            <div class = "conteinerDireitaPerfil">
                <div class="carrosselPerfil">

                    <div class="carrosselSlides">

                        <div class="slide1">
                            <img src="img/perfilDog.png" id="carrosselPerfil">
                            <div class="slideTexto1">
                                <h1 class="tituloSlide1">texto informativo1</h1>
                                <p class="infoSlide1">parafrago informativo1</p>
                            </div>
                        </div>

                        <div class="slide2">
                                <img src="img/cachorros.png" id="carrosselPerfil">
                                <div class="slideTexto2">
                                    <h1>texto informativo2</h1>
                                    <p>parafrago informativo2</p>
                                </div>
                            </div>

                        <div class="slide3">
                            <img src="img/perfilDog.png" id="carrosselPerfil">
                            <div class="slideTexto3">
                                <h1>texto informativo3</h1>
                                <p>parafrago informativo3</p>
                            </div>
                        </div>

                        <div class="slide4">
                            <img src="img/cachorros.png" id="carrosselPerfil">
                            <div class="slideTexto4">
                                <h1>texto informativo4</h1>
                                <p>parafrago informativo4</p>
                            </div>
                        </div>

                    </div>
                </div>
                        <div class="indicadores">
                            <button class="bolinha ativa"></button>
                            <button class="bolinha"></button>
                            <button class="bolinha"></button>
                            <button class="bolinha"></button>
                        </div>
                <div class="testando">
                    <?php while ($dog = $resultadoDog->fetch_assoc()) { ?>
                    <div class="card">
                        <img src="img/perfilDog.png" id="cachorroPerfil">
                        <div class="container">
                            <h4 class="nomeDog"><b><?php echo $dog['nome']; ?></b></h4>
                            <p class="racaDog"><?php echo $dog['raca'] ?></p>
                            <a class="botaoEditar" href="editarCachorro.php">Editar</a>
                            <a class="botaoExcluir" href="php/excluirCachorro.php">Excluir</a>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>