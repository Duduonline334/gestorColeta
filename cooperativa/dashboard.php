<?php

/** @var mysqli $connect */
//Inclui o arquivo de conexão com o banco de dados.
include('../connection.php');

//Inclui o arquivo de sessão para verificar se o usuário está logado.
include('../session.php');

if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $bairro = $_POST['bairro'];
    $endereco = $_POST['endereco'];

    $sql = "UPDATE pontoColeta SET nome='$nome', bairro='$bairro', endereco='$endereco' WHERE id=$id";

    if (mysqli_query($connect, $sql)) {
        echo "Ponto de coleta atualizado com sucesso.";
        header("Location: dashboard.php");
    } else {
        echo "Erro ao atualizar ponto de coleta: " . mysqli_error($connect);
    }
} else if (isset($_POST['nome']) && isset($_POST['bairro']) && isset($_POST['endereco'])) {

    $nome = $_POST['nome'];
    $bairro = $_POST['bairro'];
    $endereco = $_POST['endereco'];
    $idCooperativa = $_SESSION['user'][2];

    $sql = "INSERT INTO pontoColeta 
    (nome, bairro, endereco, idCooperativa) VALUES 
    ('$nome', '$bairro', '$endereco', $idCooperativa)";

    if (mysqli_query($connect, $sql)) {
        echo "Ponto de coleta criado com sucesso.";
        header("Location: dashboard.php");
    } else {
        echo "Erro ao criar ponto de coleta: " . mysqli_error($connect);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/modal.css">
    <title>Document</title>
</head>

<body>
    <header> <a href="data.php">Data de Coleta</a> <a href="volume.php">Volumes coletados</a></header>
    <div id="modalCreate" class="modal">
        <form action="dashboard.php" method="post">
            <input type="text" name="nome" placeholder="Nome">
            <input type="text" name="bairro" placeholder="Bairro">
            <input type="text" name="endereco" placeholder="Endereço">
            <button type="submit">Adicionar</button>
            <button type="button" onclick="closeModalCreate()">Cancelar</button>
        </form>
    </div>
    <div id="modalEdit" class="modal">
        <form action="dashboard.php" method="post">
            <input type="number" name="id" value="" readonly>
            <input type="text" name="nome" value="" placeholder="Nome">
            <input type="text" name="bairro" value="" placeholder="Bairro">
            <input type="text" name="endereco" value="" placeholder="Endereço">
            <button type="submit">Editar</button>
            <button type="button" onclick="closeModalEdit()">Cancelar</button>
        </form>
    </div>
    <div>
        <div>
            <button onclick="openModalCreate()">Adicionar Ponto de Coleta</button>
        </div>
        <tbody>
            <?php
            $idCooperativa = $_SESSION['user'][2];
            $sql = "SELECT * FROM pontoColeta where idCooperativa = $idCooperativa";
            $res = mysqli_query($connect, $sql);
            if (mysqli_num_rows($res) > 0) {
                while ($data = mysqli_fetch_assoc($res)) {

            ?>
                    <tr>
                        <td><?php echo $data['id']; ?></td>
                        <td><?php echo $data['nome']; ?></td>
                        <td><?php echo $data['bairro']; ?></td>
                        <td><?php echo $data['endereco']; ?></td>
                        <td><button type="button" onclick="openModalEdit(<?php echo $data['id'] ?>, 
                                                        <?php echo '\'' . $data['nome'] . '\'' ?>, 
                                                        <?php echo '\'' . $data['endereco'] . '\'' ?>,
                                                        <?php echo '\'' . $data['bairro'] . '\'' ?>)
                                                        ">Editar</button></td>
                    </tr>
            <?php
                }
            }
            ?>
        </tbody>
    </div>

    <script src="../script/modal.js"></script>
</body>

</html>