<?php

session_start();

require 'conexaoBD.php';


if (!isset($_SESSION["id"])) {
    header("Location: ../perfil.php");
    exit;
}



$idUser = intval($_SESSION["id"]);

$idAdo = filter_var($_POST['id'], FILTER_VALIDATE_INT);



if($idAdo === false){
    exit;
}

$sqlAdo = "SELECT id, status, cachorros_id, usuario_id FROM adocao
        WHERE id = ? AND status = 'pendente'";


$stmt = $conn->prepare($sqlAdo);
$stmt->bind_param("i", $idAdo);
$stmt->execute();

$resultado = $stmt->get_result();

$adocao = $resultado->fetch_assoc();


$resultado->free();
$stmt->close();


if($adocao === false){
    exit;
}
$idAdoUser = $adocao['usuario_id'];

$idDog = $adocao['cachorros_id'];




$sqlDog = "SELECT cachorros_id, usuario_id FROM cachorros
            WHERE cachorros_id = ?";

$stmt = $conn->prepare($sqlDog);
$stmt->bind_param("i", $idDog);
$stmt->execute();

$resultado = $stmt->get_result();

$Dog = $resultado->fetch_assoc();

$resultado->free();
$stmt->close();

if ($Dog === false){
    exit;
}

$idDono = intval($Dog['usuario_id']);

if($idDono !== $idUser){
    exit;
}

$conn->begin_transaction();

try{

$sqlRec = "UPDATE adocao AS ado SET status = 'aceita'
            WHERE ado.id = ? AND ado.status = 'pendente'
            AND EXISTS (
            SELECT 1
            FROM cachorros AS c
            WHERE ado.cachorros_id = c.cachorros_id
            AND c.usuario_id = ?)";
        

$stmt = $conn->prepare($sqlRec);
$stmt->bind_param("ii", $idAdo, $idUser);

$stmt->execute();


if($stmt->affected_rows !== 1){
    $stmt->close();
    $conn->rollback();
    header("Location: ../perfil.php");
    exit;
}
$stmt->close();




$sqlAce = "UPDATE cachorros
            SET usuario_id = ?, stats = 'Adotado'
            WHERE cachorros_id = ?
            AND usuario_id = ?
            AND stats = 'Disponivel'";
        

$stmt = $conn->prepare($sqlAce);
$stmt->bind_param("iii", $idAdoUser, $idDog, $idUser);

$stmt->execute();

if($stmt->affected_rows !== 1){
    $stmt->close();
    $conn->rollback();
    header("Location: ../perfil.php");
    exit;
}
$stmt->close();

$conn->commit();


}catch (Throwable $e){
    $conn->rollback();
    throw $e;
}

header("Location: ../perfil.php");
exit;

?>