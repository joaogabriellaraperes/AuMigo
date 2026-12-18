<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../index.php");
    exit;
}

require 'conexaoBD.php';

$idUsuario = $_SESSION["id"];
$idDog = $_POST["id"];

$nome = $_POST["formNomedog"];
$raca = $_POST["formRaca"];
$idade = $_POST["formIdade"];
$porte = $_POST["porte"];
$sexo = $_POST["sexo"];

$sql = "UPDATE cachorros SET nome = ?, raca = ?, idade = ?, porte = ?, sexo = ? 
        WHERE cachorros_id = ? AND usuario_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssissii", $nome, $raca, $idade, $porte, $sexo, $idDog, $idUsuario);

$stmt->execute();

header("Location: ../perfil.php");
exit;
?>