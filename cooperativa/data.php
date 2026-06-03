<?php

/** @var mysqli $connect */
include('../connection.php');

include('../session.php');
$idCooperativa = $_SESSION['user'][2];
if(isset($_GET['bairro']) && !empty($_GET['bairro'])) {
    $bairro = $_GET['bairro'];
    $sql = "SELECT * FROM dataColeta WHERE bairro LIKE '%$bairro%' and idCooperativa = $idCooperativa";
}else{
    $sql = "SELECT * FROM dataColeta where idCooperativa = $idCooperativa";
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
    <header><a href="dashboard.php">Dashboard</a> <a href="volume.php">Volumes coletados</a></header>
    <div>
        <div>
            <form action="data.php" method="get">
                <input type="text" name="bairro" placeholder="Bairro" value="<?php if(isset($bairro)) echo $bairro ?>">
                <button type="submit">Filtrar</button>
            </form>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Bairro</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($connect, $sql);
                if (mysqli_num_rows($res) > 0) {
                    while ($data = mysqli_fetch_assoc($res)) {
                    $dataColeta = $data['data'];
                    $bairro = $data['bairro'];
                    $idData = $data['id'];
                ?>
                        <tr>
                            <td><?php echo $dataColeta; ?></td>
                            <td><?php echo $bairro; ?></td>
                            <td><button onclick="openModalCreate(<?php echo $idData; ?>, 
                                                                '<?php echo $dataColeta; ?>', 
                                                                '<?php echo $bairro; ?>')">
                                                                Registrar volume</button></td>
                        </tr>
                <?php
                    }
                }else {
                    echo "Nenhuma data de coleta encontrada.";
                    $data = null;
                }
                ?>
            </tbody>
        </table>
    </div>
    <div id="modalCreate" class="modal">
        <form action="volume.php" method="post">
            <input type="date" name="data" placeholder="dd/mm/aaaa" value="" readonly>
            <input type="text" name="bairro" placeholder="Bairro" value="" readonly>
            <input type="number" name="papel" placeholder="Papel">
            <input type="number" name="plastico" placeholder="Plástico">
            <input type="number" name="metal" placeholder="Metal">
            <input type="number" name="vidro" placeholder="Vidro">
            <input type="number" name="idData" value="">
            <button type="submit">Adicionar</button>
            <button type="button" onclick="closeModalCreate()">Cancelar</button>
        </form>
    </div>
    <script src="../script/modalVol.js"></script>
</body>

</html>