
<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

require 'php/conexaoBD.php';

$id = $_SESSION["id"];

$sql = "SELECT nome, email, CPF, Tel, foto_perfil FROM usuarios WHERE id = ?";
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


$sqlAdo = "SELECT c.usuario_id,c.cachorros_id, c.nome, ado.nome_adotante, ado.telefone, ado.data_doacao, ado.status, ado.id
            FROM cachorros AS c
            INNER JOIN adocao AS ado
                ON c.cachorros_id = ado.cachorros_id
            WHERE c.usuario_id = ?
                AND ado.status = 'pendente'
                ";

$stmt = $conn->prepare($sqlAdo);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultadoAdo = $stmt->get_result();




?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuMigo</title>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/perfil.css">
    <link rel="stylesheet" href="css/modal.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/4.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css">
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


                    <div class="perfil">
                        <form method="POST" action="php/imgPerfil.php" id="formPerfil" enctype="multipart/form-data">
                            <label for="imagemPerfil" id="imgPerfil"><i class="fi fi-sr-download"></i></label>

                            <img src= "img/imgPerfil/<?=$usuario['foto_perfil']?>" id="fotoPerfil">

                            <input accept="image/*" type="file" name="imagemPerfil" id="imagemPerfil">
                        </form>


                    </div>

                
                    <div class="nomePerfil">

                        <div class="nome">
                        
                            <h1 id="nomePerfil"><?php echo $usuario['nome']; ?></h1>

                            <div class="opcaoPerfil">
                                <button class="abrirModal"><i class="fi fi-sr-pencil"></i></button>
                                <div class="fade hide"></div>
                                <div class= "modal hide">
                                    <div class="alterarDados">
                                        <button class="fecharModal">fechar</button>

                                        <form class="form" id="formulario" method="post">
                                            <div class="mudarDados">
                                                <div class = "grupoinput">
                                                    <span class = "tag"><label for="formNovoNome">Novo Nome</label></span>
                                                    <input type="email" name="formNovoNome" id="formNovoNome" placeholder="Ex:Falling in reverse..." required>
                                                </div>
                                                <div class = "grupoinput">
                                                    <span class = "tag"><label for="formSenha">Sua Senha</label></span>
                                                    <input type="password" name="formSenha" id="formSenha" placeholder="" required>
                                                </div>
                                                <div class="grupoinput">
                                                    <input type="submit" id="formAlterar" value="Alterar">
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="email">
                            <h3 id="emailPerfil"><?php echo $usuario['email']; ?></h3>


                            <div class="opcaoPerfil">
                                <button class="abrirModal"><i class="fi fi-sr-pencil"></i></button>
                                <div class="fade hide"></div>
                                <div class= "modal hide">
                                    <div class="alterarDados">
                                        <button class="fecharModal">fechar</button>

                                        <form class="form" id="formulario" method="post">
                                            <div class="mudarDados">
                                                <div class = "grupoinput">
                                                    <span class = "tag"><label for="formNovoEmail">Novo Email</label></span>
                                                    <input type="email" name="formNovoEmail" id="formNovoEmail" placeholder="Ex:AuMigo@gmail.com..." required>
                                                </div>
                                                <div class = "grupoinput">
                                                    <span class = "tag"><label for="formSenha">Sua Senha</label></span>
                                                    <input type="password" name="formSenha" id="formSenha" placeholder="" required>
                                                </div>
                                                <div class="grupoinput">
                                                    <input type="submit" id="formAlterar" value="Alterar">
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="senha">
                            <h3 id="emailPerfil">Alterar Senha</h3>


                            <div class="opcaoPerfil">
                                <button class="abrirModal"><i class="fi fi-sr-lock"></i></button>
                                <div class="fade hide"></div>
                                <div class= "modal hide">
                                    <div class="alterarDados">
                                        <button class="fecharModal">fechar</button>

                                        <form class="form" id="formulario" method="post">
                                            <div class="mudarDados">
                                                <div class = "grupoinput">
                                                    <span class = "tag"><label for="formNovaSenha">Nova Senha</label></span>
                                                    <input type="email" name="formNovaSenha" id="formNovaSenha" placeholder="" required>
                                                </div>
                                                <div class = "grupoinput">
                                                    <span class = "tag"><label for="formSenha">Sua Senha</label></span>
                                                    <input type="password" name="formSenha" id="formSenha" placeholder="" required>
                                                </div>
                                                <div class="grupoinput">
                                                    <input type="submit" id="formAlterar" value="Alterar">
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                        </div>

                        



                    </div>
                </div>

                    <div class="adocao">

                        <div class="arrumar">

                            <?php while ($adocao = $resultadoAdo->fetch_assoc()) { ?>
                            <div class="card">

                                <img src="img/perfilDog.png" id="cachorroPerfil">

                                <div class="container">

                                    <h4 class="nomeDog"><b><?php echo $adocao['nome_adotante']; ?></b></h4>
                                    <h4 class="nomeDog"><b><?php echo $adocao['nome']; ?></b></h4>
                                    <p class="racaDog"><?php echo $adocao['telefone'] ?></p>
                                    <p class="racaDog"><?php echo $adocao['data_doacao'] ?></p>


                                    


                                    <div class="opcaoPerfil">
                                        <button class="aceitar">aceitar</button>


                                        <form name="id" action="php/recusarAdocao.php" method="POST">

                                            <button type="submit" class="recusar">recusar</button>
                                            <input type="hidden" name="id" value=<?php echo $adocao['id']?>>
                                            
                                        </form>
                                    </div>


                                </div>
                            </div>
                            <?php } ?>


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


                            


                            <div class="opcaoPerfil">
                                <button class="abrirModal">Editar</button>
                                <div class="fade hide"></div>
                                <div class= "modal hide">
                                    <div class="alterarDados">
                                        <button class="fecharModal">fechar</button>


                                        <form class="formdireita" id="formulario" method="post" action="php/atualizarCachorro.php">
                                            <input type="hidden" name="id" value="<?php echo $dog['cachorros_id']; ?>">
                                            <div class = "grupoinput">
                                                <span class = "tag"><label for="formNomedog" >Nome Do Cachorro</label></span>
                                                <input type="text" name="formNomedog" id="formNomedog" value="<?php echo $dog['nome']; ?>" required>
                                            </div>
                                            <div class = "grupoinput">
                                                <span class = "tag"><label for="formRaca" >Raça Do Cachorro</label></span>
                                                <input type="text" name="formRaca"  id="formRaca" value="<?php echo $dog['raca']; ?>">
                                            
                                            </div>
                                            <div class = "grupoinput">
                                                <span class = "tag"><label for="formIdade">Idade Do Cachorro</label></span>
                                                <input type="number" min="0"  max="25" step="1"  name="formIdade" id="formIdade" value="<?php echo $dog['idade']; ?>" >
                                            </div>
                                            <div class = "grupoinput">
                                                <span class = "tag"><label for="formPorte">Porte Do Cachorro</label></span>
                                                <select name="porte">
                                                    <option value="Pequeno" <?php if ($dog['porte'] == 'Pequeno') echo 'selected'; ?>>Pequeno</option>

                                                    <option value="Medio" <?php if ($dog['porte'] == 'Medio') echo 'selected'; ?>>Médio</option>

                                                    <option value="Grande" <?php if ($dog['porte'] == 'Grande') echo 'selected'; ?>>Grande</option>
                                                </select>
                                            </div>
                                            <div class = "grupoinput">
                                                <span class = "tag"><label for="formSexo">Sexo Do Cachorro</label></span>
                                                <select name="sexo">
                                                    <option value="Masculino" <?php if ($dog['sexo'] == 'Masculino') echo 'selected'; ?>>Masculino</option>

                                                    <option value="Feminino" <?php if ($dog['sexo'] == 'Feminino') echo 'selected'; ?>>Feminino</option>
                                                </select>
                                            </div>
                                            <div class="grupoinput">
                                                <input type="submit" id="formEnviar" value="Enviar">
                                            </div>
                                        </form>





                                    </div>
                                </div>
                            </div>


                            <form class="botaoExcluir" method="POST" action="php/excluirCachorro.php"
                                onsubmit="return confirm('Tem certeza que deseja excluir este cachorro?')">
                                <input type="hidden" name="id" value="<?= $dog['cachorros_id']?>">
                                <button type="submit" class="botaoExcluir">Excluir</button>
                            </form>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>