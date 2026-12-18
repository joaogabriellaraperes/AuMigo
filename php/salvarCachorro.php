<?php
session_start();
?>

<?php
require 'conexaoBD.php';



if (!isset($_SESSION["id"])) {
    header("Location:../index.php");
    exit;
}

$nomeDog    = $_POST['formNomedog'];
$raca     = $_POST['formRaca'];
$idadeDog  = $_POST['formIdade'];
$porte   = $_POST['formPorte'];
$sexo   = $_POST['formSexo'];

$usuario_id = $_SESSION["id"];

$sql = "INSERT INTO cachorros (nome, raca, idade, porte, sexo, stats, usuario_id) 
        VALUES (?, ?, ?, ?, ?, 'Disponivel', ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssissi", $nomeDog, $raca, $idadeDog, $porte, $sexo, $usuario_id);

if ($stmt->execute()) {
    header("Location: ../listarCachorro.php");
    exit;
} else {
    echo "Erro ao cadastrar cachorro.";
}

?>

