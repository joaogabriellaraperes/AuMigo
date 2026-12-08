<?php
session_start();
?>

<?php
require 'conexaoBD.php';
    
    $email   = $_POST['formEmail'];
    $senha   = $_POST['formSenha'];

    $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = ?";

    
    if($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $email); 
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
    }
        if ($usuario == null){
            header("Location: ../login.html?erro=1");
        }
        
        else{
            $validar = password_verify($senha, $usuario['senha']);
                if ($validar == true){
                    $_SESSION["id"] = $usuario['id'];
                    header("Location: /cachorro/index.php");
                    exit;
                }
                
                else{
                    header("Location: ../login.html?erro=1");
                    }
            }
        

?>