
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
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/perfil.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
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
        <div class="dogs">
            <div class="dogEsquerda">
                <h2 id = "perfil">Perfil</h2>
                <p id="nomePerfil">Nome: <?php echo $usuario['nome']; ?></p>
                 <?php while ($dog = $resultadoDog->fetch_assoc()) { ?>
                <table class="tabelaPerfil">
                <tr>
                    <th colspan="2"><?php echo $dog['nome']; ?></th>
                <tr>
                    <td >Raça</td>
                    <td ><?php echo $dog['raca'] ?></td>
                </tr>
                <tr>
                    <td >Idade</td>
                    <td ><?php echo $dog['idade'] ?></td>
                </tr>
                <tr>
                    <td >Porte</td>
                    <td ><?php echo $dog['porte']?></td>
                </tr>
                <tr>
                    <td >Sexo</td>
                    <td ><?php echo $dog['sexo'] ?></td>
                </tr>
                <tr>
                    <td><a class="botaoEditar" href="editarCachorro.php?id=<?php echo $dog['cachorros_id']; ?>">Editar</a></td>
                    <td><form class="botaoExcluir" action="php/excluirCachorro.php" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este cachorro?');">
                    <input type="hidden" name="id" value="<?php echo $dog['cachorros_id']; ?>">
                    <button class="botaoExcluir" type="submit">Excluir</button></td>
                </form>
    </td>
</tr>
            
                </table>
                <?php } ?>
            </div>
            <div class = "dogDireita">
                <h1 id="nomeDoar">Doar</h1>
                <img id="cachorrosPerfil" src="img/perfilDog.png">
                <a class = "adotePerfil" href="cadastroDog.php">Doar um AuMigo</a>
            </div>
        </div>
    </div>
</body>
</html>