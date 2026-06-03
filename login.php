<?php
//Inclui o arquivo de conexão com o banco de dados.
include("connection.php");

if (isset($_POST['email']) && isset($_POST['senha'])) {

    //Recebe os dados do formulário de login.
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    //Comando SQL para verificar se o email e a senha existem no banco de dados.
    $sql = "SELECT * FROM usuario WHERE email = '$email'";

    //Executa o comando SQL.
    $result = mysqli_query($connect, $sql);

    //Verifica se o comando SQL retornou algum resultado.
    if (mysqli_num_rows($result) > 0) {

        // Armazena os dados do usuário em um array.
        $usuario = mysqli_fetch_assoc($result);

        if ($usuario['senha'] === $senha) {
            // Inicia uma sessão.
            session_start();

            if ($usuario['nivelAcesso'] == 1) {
                // Armazena o id, nivel de acesso e o id da cooperativa do usuário na sessão.
                $_SESSION['user'] = [$usuario['id'], $usuario['nivelAcesso'], $usuario['idCooperativa']];
            } else {
                // Armazena o id e o nivel de acesso do usuário na sessão.   
                $_SESSION['user'] = [$usuario['id'], $usuario['nivelAcesso']];
            }



            if ($usuario['nivelAcesso'] == 2) {
                // Redireciona para a página inicial.
                header("location: admin/cadastroCoop.php");
            } else if ($usuario['nivelAcesso'] == 1) {
                // Redireciona para a página de cooperativa.
                header("location: cooperativa/dashboard.php");
            } else {
                // Redireciona para a página de administração.
                header("location: index.php");
            }
        }
    } else {
        echo "Email ou senha incorretos.";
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
    <form action="login.php" method="post">
        <input type="email" name="email" id="">
        <input type="password" name="senha" id="">
        <button type="submit">Login</button>
    </form>
</body>

</html>