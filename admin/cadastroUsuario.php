<?php

/** @var mysqli $connect */
//Inclui o arquivo de conexão com o banco de dados.
include('../connection.php');

//Inclui o arquivo de sessão para verificar se o usuário está logado.
include('../session.php');

if (isset($_POST['nome']) && isset($_POST['email']) && isset($_POST['senha'])) {

    //Recebe os dados do formulário de cadastro.
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $cooperativa = $_POST['cooperativa'];
    $nivelAcesso = $_POST['nivelAcesso'];

    $sqlCoop = "SELECT id FROM cooperativa WHERE nome = '$cooperativa'";
    $resultCoop = mysqli_query($connect, $sqlCoop);

    if (mysqli_num_rows($resultCoop) > 0) {
        $row = mysqli_fetch_assoc($resultCoop);
        $idCooperativa = $row['id'];
    } else {
        echo "Cooperativa não encontrada.";
        exit;
    }
    //Comando SQL para inserir os dados do usuário no banco de dados.
    $sql = "INSERT INTO usuario (nome, email, senha, idCooperativa, nivelAcesso) VALUES ('$nome', '$email', '$senha', $idCooperativa, $nivelAcesso)";

    //Executa o comando SQL.
    if (mysqli_query($connect, $sql)) {
        echo "Usuário cadastrado com sucesso.";
    } else {
        echo "Erro ao cadastrar usuário: " . mysqli_error($connect);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <header>
        <a href="cadastroCoop.php">Cadastrar Cooperativa</a>
        <a href="cadastroDiaColeta.php">Cadastrar Dia de Coleta</a>
    </header>
    <div>
        <form action="cadastroUsuario.php" method="post">
            <input type="text" name="nome" id="" placeholder="nome">
            <input type="text" name="email" id="" placeholder="email">
            <input type="password" name="senha" id="" placeholder="senha">
            <input type="text" name="cooperativa" id="" placeholder="cooperativa">
            <input type="number" name="nivelAcesso" id="" placeholder="nivelAcesso">
            <button type="submit">Cadastrar</button>
        </form>
    </div>
</body>

</html>