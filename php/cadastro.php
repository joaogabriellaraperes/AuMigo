
    
    <?php
    require 'conexaoBD.php';
 
    session_start();

    $nome    = $_POST['formNome'];
    $tel    = $_POST['formTel'];
    $CPF  = $_POST['formCPF'];
    $email   = $_POST['formEmail'];
    $senha   = $_POST['formSenha'];
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, Tel, CPF, email, senha) 
            VALUES (?, ?, ?, ?, ?)";
    if($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssss", $nome, $tel, $CPF, $email, $senhaHash); 
        $stmt->execute();
        $usuarioId = $conn -> insert_id;     
        $_SESSION["id"] = $usuarioId;
        header("Location: /cachorro/index.php");
        exit;
    }

    else {
        echo "Erro no SQL: " . $conn->error;
        echo "<br>Consulta: " . $sql;
    }
    ?>