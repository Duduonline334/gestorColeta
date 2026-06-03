<?php

/** @var mysqli $connect */
include('../connection.php');
include('../session.php');

if (isset($_POST['data']) && isset($_POST['bairro']) && isset($_POST['cooperativa'])) {
    $data = $_POST['data'];
    $bairro = $_POST['bairro'];
    $cooperativa = $_POST['cooperativa'];

    $sqlCoop = "SELECT id FROM cooperativa WHERE nome = '$cooperativa'";
    $resultCoop = mysqli_query($connect, $sqlCoop);
    if (mysqli_num_rows($resultCoop) > 0) {
        $row = mysqli_fetch_assoc($resultCoop);
        $idCooperativa = $row['id'];
    } else {
        echo "Cooperativa não encontrada.";
        exit;
    }


    $sql = "INSERT INTO dataColeta (data, bairro, idCooperativa) VALUES ('$data', '$bairro', $idCooperativa)";
    if (mysqli_query($connect, $sql)) {
        $_SESSION['message'] = "Dia de coleta registrado com sucesso.";
        header("Location: cadastroDiaColeta.php");
    } else {
        $_SESSION['message'] = "Erro ao registrar dia de coleta: " . mysqli_error($connect);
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
            <?php
            if (isset($_SESSION['message'])) {
                echo $_SESSION['message'];
                unset($_SESSION['message']);
            }
            ?>
    <div>
        <form action="cadastroDiaColeta.php" method="post">
            <input type="date" name="data" id="" placeholder="Data">
            <input type="text" name="bairro" id="" placeholder="Bairro">
            <input list="cooperativas" name="cooperativa" id="cooperativa" placeholder="Cooperativa...">

            <datalist id="cooperativas">
                <?php
                $sql = "SELECT nome FROM cooperativa";
                $result = mysqli_query($connect, $sql);
                while ($dataCoop = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $dataCoop['nome'] . "'>";
                }
                ?>
            </datalist>>
            <button type="submit">Cadastrar</button>
        </form>
    </div>
</body>

</html>