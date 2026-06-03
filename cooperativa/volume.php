<?php

/** @var mysqli $connect */
include('../connection.php');
include('../session.php');

$idCooperativa = $_SESSION['user'][2];
if (isset($_POST['idData'])) {
    $idData = $_POST['idData'];
    $papel = $_POST['papel'];
    $plastico = $_POST['plastico'];
    $metal = $_POST['metal'];
    $vidro = $_POST['vidro'];
    $data = $_POST['data'];
    $bairro = $_POST['bairro'];
    $idCooperativa = $_SESSION['user'][2];
    
    $sql = "INSERT INTO volume (quantPapel, 
                                quantPlastico, 
                                quantMetais, 
                                quantVidro, 
                                idData, 
                                data, 
                                bairro,
                                idCooperativa) 
                                VALUES ($papel, 
                                        $plastico, 
                                        $metal, 
                                        $vidro, 
                                        $idData, 
                                        '$data', 
                                        '$bairro',
                                        $idCooperativa)";
    echo $sql;
    if (mysqli_query($connect, $sql)) {
        $_SESSION['message'] = "Volume registrado com sucesso.";
        $sqlUpdate = "UPDATE dataColeta SET isColetado = true WHERE id = $idData";
        mysqli_query($connect, $sqlUpdate);
        header("Location: data.php");
    } else {
        $_SESSION['message'] = "Erro ao registrar volume: " . mysqli_error($connect);
    }
}
if (isset($_GET['bairro']) && !empty($_GET['bairro'])) {
    
    $bairro = $_GET['bairro'];
    $sql = "SELECT * FROM volume WHERE bairro LIKE '%$bairro%' and idCooperativa = $idCooperativa";
} else if (isset($_GET['data']) && !empty($_GET['data'])) {
    $dataColeta = $_GET['data'];
    $sql = "SELECT * FROM volume WHERE data = '$dataColeta' and idCooperativa = $idCooperativa";
} else {
    $sql = "SELECT * FROM volume where idcooperativa = $idCooperativa";
}


$sqlMaterial = "SELECT sum(quantPapel) as quantPapel, sum(quantPlastico) as quantPlastico, sum(quantMetais) as quantMetal, sum(quantVidro) as quantVidro FROM volume where idCooperativa = $idCooperativa";
$sqlQuantEntrega = "SELECT MONTH(data) as data, count(data) as quantEntrega FROM dataColeta WHERE idCooperativa = $idCooperativa and isColetado = true group by MONTH(data) order by MONTH(data);";
$sqlBairro = "SELECT bairro, sum(quantPapel) + sum(quantPlastico) + sum(quantMetais) + sum(quantVidro) as total FROM volume WHERE idCooperativa = $idCooperativa GROUP BY bairro ORDER BY total DESC LIMIT 5;";
$sqlData = "SELECT MONTH(data) as data, sum(quantPapel) + sum(quantPlastico) + sum(quantMetais) + sum(quantVidro) as total FROM volume WHERE idCooperativa = $idCooperativa GROUP BY MONTH(data) ORDER BY total DESC LIMIT 5;";
$resultMaterial = mysqli_query($connect, $sqlMaterial);
if($resultMaterial){
    $dataMaterial = mysqli_fetch_assoc($resultMaterial);
}else{
    $dataMaterial = [];
}
$resultQuantEntrega = mysqli_query($connect, $sqlQuantEntrega);
if($resultQuantEntrega){
    $dataQuantEntrega = mysqli_fetch_all($resultQuantEntrega, MYSQLI_ASSOC);
}else{
    $dataQuantEntrega = [];
}
$resultBairro = mysqli_query($connect, $sqlBairro);
if($resultBairro){
    $dataBairro = mysqli_fetch_all($resultBairro, MYSQLI_ASSOC);
}else{
    $dataBairro = [];
}
$resultData = mysqli_query($connect, $sqlData);
if($resultData){
    $dataData = mysqli_fetch_all($resultData, MYSQLI_ASSOC);
}else{
    $dataData = [];
}
$mes = ["Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        function gerarPDFMaterial() {

            const {jsPDF} = window.jspdf;

            const doc = new jsPDF();

            doc.text("Relatório de quantidade de material", 10, 10);

            doc.text("Papel:  <?php echo $dataMaterial['quantPapel']; ?> kg", 10, 20);
            doc.text("Plástico: <?php echo $dataMaterial['quantPlastico']; ?> kg", 10, 30);
            doc.text("Metal: <?php echo $dataMaterial['quantMetal']; ?> kg", 10, 40);
            doc.text("Vidro: <?php echo $dataMaterial['quantVidro']; ?> kg", 10, 50);
            doc.text("Total: <?php echo $dataMaterial['quantPapel'] + $dataMaterial['quantPlastico'] + $dataMaterial['quantMetal'] + $dataMaterial['quantVidro']; ?> kg", 10, 60);

            doc.save("relatorioMaterial.pdf");
        }
        function gerarPDFQuantEntrega() {

            const {jsPDF} = window.jspdf;

            const doc = new jsPDF();

            doc.text("Relatório de quantidade de dias que teve coleta no mês", 10, 10);
            <?php  $num = 20; foreach($dataQuantEntrega as $data){ ?>
                doc.text("<?php echo $mes[$data['data'] - 1]; ?>: <?php echo $data['quantEntrega']; ?>", 10, <?php print($num);?>);
            <?php $num += 10; } ?>

            doc.save("relatorioQuantEntrega.pdf");
        }
        
        function gerarPDFBairro() {

            const {jsPDF} = window.jspdf;

            const doc = new jsPDF();

            doc.text("Relatório dos 5 bairros com mais coleta", 10, 10);
            <?php  $num = 20; foreach($dataBairro as $data){ ?>
                doc.text("<?php echo $data['bairro']; ?>: <?php echo $data['total']; ?>", 10, <?php print($num);?>);
            <?php $num += 10; } ?>

            doc.save("relatorioBairro.pdf");
        }
        function gerarPDFData() {

            const {jsPDF} = window.jspdf;

            const doc = new jsPDF();

            doc.text("Relatório dos 5 meses com mais coletas", 10, 10);
            <?php  $num = 20; foreach($dataData as $data){ ?>
                doc.text("<?php echo $mes[$data['data'] - 1]; ?>: <?php echo $data['total']; ?>", 10, <?php print($num);?>);
            <?php $num += 10; } ?>

            doc.save("relatorioData.pdf");
        }
    </script>
    <title>Document</title>
</head>

<body>
    <header> <a href="data.php">Data de Coleta</a> <a href="volume.php">Volumes coletados</a> </header>
    <div>
        <button onclick="gerarPDFMaterial()">Gerar PDF - Material</button>
        <button onclick="gerarPDFQuantEntrega()">Gerar PDF - Quantidade de Entregas</button>
        <button onclick="gerarPDFBairro()">Gerar PDF - Bairro</button>
        <button onclick="gerarPDFData()">Gerar PDF - Data</button>
    </div>
    <div>
        <?php
        if (isset($_SESSION['message'])) {
            echo $_SESSION['message'];
            unset($_SESSION['message']);
        }
        ?>
    </div>
    <div>
        <div>
            <form action="volume.php" method="get">
                <input type="text" name="bairro" placeholder="Bairro" value="<?php if(isset($bairro)) echo $bairro; ?>">
                <input type="date" name="data" placeholder="Data" value="<?php if(isset($dataColeta)) echo $dataColeta; ?>">
                <button type="submit">Filtrar</button>
            </form>
        </div>
        <table>
             <thead>
            <tr>
                <th>Data</th>
                <th>Bairro</th>
                <th>Papel</th>
                <th>Plástico</th>
                <th>Metais</th>
                <th>Vidro</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($connect, $sql);
            if (mysqli_num_rows($res) > 0) {
                while ($data = mysqli_fetch_assoc($res)) {
                    $total = $data['quantPapel'] + $data['quantPlastico'] + $data['quantMetais'] + $data['quantVidro'];
            ?>
                    <tr>
                        <td><?php echo $data['data']; ?></td>
                        <td><?php echo $data['bairro']; ?></td>
                        <td><?php echo $data['quantPapel']; ?></td>
                        <td><?php echo $data['quantPlastico']; ?></td>
                        <td><?php echo $data['quantMetais']; ?></td>
                        <td><?php echo $data['quantVidro']; ?></td>
                        <td><?php echo $total ?></td>
                    </tr>
            <?php
                }
            }
            ?>
        </tbody>
        </table>
    </div>


</body>
</html>