<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST["id"]) || !is_numeric($_POST["id"])) {
    header("Location: ../perfil.php");
    exit;
}

require 'conexaoBD.php';

$idUsuario = $_SESSION["id"];
$idDog = $_POST["id"];

$sql = "DELETE FROM cachorros WHERE cachorros_id = ? AND usuario_id = ? AND stats = 'Disponivel' AND adotante_id IS NULL";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $idDog, $idUsuario);
$stmt->execute();

header("Location: ../perfil.php");
exit;
?>