<?php
    /** @var mysqli $connect */
    //Inclui o arquivo de conexão com o banco de dados.
    include ('../connection.php');

    //Inclui o arquivo de sessão para verificar se o usuário está logado.
    include ('../session.php');

    if(isset($_POST['nome']) && isset($_POST['cnpj']) && isset($_POST['endereco']) && isset($_POST['telefone'])){

        //Recebe os dados do formulário de cadastro.
        $nome = $_POST['nome'];
        $cnpj = $_POST['cnpj'];
        $endereco = $_POST['endereco'];
        $telefone = $_POST['telefone'];

        //Comando SQL para inserir os dados da cooperativa no banco de dados.
        $sql = "INSERT INTO cooperativa (nome, cnpj, endereco, telefone) 
        VALUES ('$nome', '$cnpj', '$endereco', '$telefone')";

        //Executa o comando SQL.
        if(mysqli_query($connect, $sql)){
            echo "Cooperativa cadastrada com sucesso.";
        } else {
            echo "Erro ao cadastrar cooperativa: " . mysqli_error($connect);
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
        <a href="cadastroUsuario.php">Cadastrar Usuário</a>
        <a href="cadastroDiaColeta.php">Cadastrar Dia de Coleta</a>
    </header>
    <div>
        <form action="cadastroCoop.php" method="post">
            <input type="text" name="nome" id="" placeholder="nome">
            <input type="text" name="cnpj" id="" placeholder="CNPJ">
            <input type="text" name="endereco" id="" placeholder="endereço">
            <input type="text" name="telefone" id="" placeholder="telefone">
            <button type="submit">Cadastrar</button>
        </form>
    </div>
</body>
</html>