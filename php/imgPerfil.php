<?php 
session_start();

require 'conexaoBD.php';

if (!isset($_SESSION["id"])) {
    header("Location: ../perfil.php");
    exit;
}

$id = $_SESSION["id"];

$idUsuario = $id;


$img = $_FILES['imagemPerfil'];

if ($img['error'] !== UPLOAD_ERR_OK){
        header("Location: ../perfil.php");
        exit;
}

if($img['size'] > 5 * 1024 * 1024){
        echo 'imagem muito grande';
        header("Location: ../perfil.php");
        exit;
}


$finfo = new finfo(FILEINFO_MIME_TYPE);

$mime  = $finfo->file($img['tmp_name']);

$permitidos = ['image/jpeg', 'image/png', 'image/webp'];

if (!in_array($mime, $permitidos, true)) {
    die('O arquivo não é uma imagem permitida.');
}

$extensao = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

$novoNome = bin2hex(random_bytes(16)) . '.' . $extensao[$mime];

$nomeImagem = $novoNome;

if (move_uploaded_file($img ['tmp_name'], '../img/imgPerfil/'.$novoNome) !== true){
        header("Location: ../perfil.php");
        exit;
};

$sql = "UPDATE usuarios SET foto_perfil = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $nomeImagem, $idUsuario);

$stmt->execute();

if($stmt->affected_rows !== 1){
    header("Location: ../perfil.php");
    exit;
}

header("Location: ../perfil.php");

?>