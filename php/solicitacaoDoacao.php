<?php

session_start();

require 'conexaoBD.php';

if (!isset($_SESSION["id"])) {
    header("Location: ../listarCachorro.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../listarCachorro.php");
    exit;
}



if (!isset($_POST['cachorros_id'])) {
    echo "Cachorro encontrado";
    exit;
}

$idUsuario = $_SESSION["id"];

$dogId = $_POST['cachorros_id'];

if(filter_var($dogId, FILTER_VALIDATE_INT)=== false){;
    exit;
        
}

$sql = "SELECT cachorros_id, usuario_id, stats FROM cachorros WHERE cachorros_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $dogId);

$stmt->execute();

$resultado = $stmt->get_result(); 


if ($resultado) {
    if (($resultado->num_rows) === 0){
        exit;
    }
}

$dog = $resultado->fetch_assoc();

if ($dog['stats'] !== 'Disponivel'){
    echo "Cachorro disponível";
    exit;
}
    
if($dog['usuario_id'] === $idUsuario ){
    echo "Usuário encontrado";
    exit;
}


$sql = "SELECT nome, tel FROM usuarios WHERE id = ?";

    
    if($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $idUsuario); 
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
    }


$sqlInsert = "INSERT INTO adocao (nome_adotante, telefone, data_doacao, cachorros_id, usuario_id, status) 
        VALUES (?, ?, NOW(), ?, ?, 'pendente')";




$stmt = $conn->prepare($sqlInsert);
$stmt->bind_param("ssii", $usuario['nome'], $usuario['tel'], $dogId, $idUsuario);

if($stmt->execute() === true){
    if($stmt->affected_rows === 1){
        $stmt->error;
        header("Location: ../listarCachorro.php");
        exit;
        }

}

?>
