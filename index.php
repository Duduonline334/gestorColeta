<?php
//Inclui o arquivo de conexão com o banco de dados.
include('connection.php');

//Inclui o arquivo de sessão para verificar se o usuário está logado.
include('session.php');


$sqlMaterial = "SELECT sum(quantPapel) as quantPapel, sum(quantPlastico) as quantPlastico, sum(quantMetais) as quantMetal, sum(quantVidro) as quantVidro FROM volume;";
$sqlCooperativa = "SELECT cooperativa.nome, sum(quantPapel) + sum(quantPlastico) + sum(quantMetais) + sum(quantVidro) as total FROM volume INNER JOIN cooperativa ON volume.idcooperativa = cooperativa.id GROUP BY cooperativa.nome ORDER BY total DESC LIMIT 5;";
$sqlBairro = "SELECT bairro, sum(quantPapel) + sum(quantPlastico) + sum(quantMetais) + sum(quantVidro) as total FROM volume GROUP BY bairro ORDER BY total DESC LIMIT 5;";
$sqlData = "SELECT MONTH(data) as data, sum(quantPapel) + sum(quantPlastico) + sum(quantMetais) + sum(quantVidro) as total FROM volume GROUP BY MONTH(data) ORDER BY total DESC LIMIT 5;";
$resultMaterial = mysqli_query($connect, $sqlMaterial);
if ($resultMaterial) {
    $dataMaterial = mysqli_fetch_assoc($resultMaterial);
} else {
    $dataMaterial = [];
}
$resultCooperativa = mysqli_query($connect, $sqlCooperativa);
if ($resultCooperativa) {
    $dataCooperativa = mysqli_fetch_all($resultCooperativa, MYSQLI_ASSOC);
} else {
    $dataCooperativa = [];
}
$resultBairro = mysqli_query($connect, $sqlBairro);
if ($resultBairro) {
    $dataBairro = mysqli_fetch_all($resultBairro, MYSQLI_ASSOC);
} else {
    $dataBairro = [];
}
$resultData = mysqli_query($connect, $sqlData);
if ($resultData) {
    $dataData = mysqli_fetch_all($resultData, MYSQLI_ASSOC);
} else {
    $dataData = [];
}
$mes = ["Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load("current", {
            packages: ["corechart"]
        });
        google.charts.setOnLoadCallback(pizza);
        google.charts.setOnLoadCallback(cooperativa);
        google.charts.setOnLoadCallback(bairro);
        google.charts.setOnLoadCallback(data);

        function pizza() {

            var data = google.visualization.arrayToDataTable([
                ["Material", "Quantidade"],
                ["Papel", <?php echo $dataMaterial['quantPapel']; ?>],
                ["Plastico", <?php echo $dataMaterial['quantPlastico']; ?>],
                ["Metal", <?php echo $dataMaterial['quantMetal']; ?>],
                ["Vidro", <?php echo $dataMaterial['quantVidro']; ?>],
            ]);

            var options = {
                title: "Quantidade de materiais coletados",
            };
            var chart = new google.visualization.PieChart(
                document.getElementById("pizza"),
            );
            chart.draw(data, options);
        }

        function cooperativa() {

            var data = google.visualization.arrayToDataTable([
                ["Cooperativa", "Quantidade"],
                <?php foreach ($dataCooperativa as $cooperativa) { ?>[<?php echo json_encode($cooperativa['nome']); ?>, <?php echo $cooperativa['total']; ?>],
                <?php } ?>
            ]);

            var options = {
                title: "Cooperativa que mais coletam",
            };
            var chart = new google.visualization.PieChart(
                document.getElementById("coluna"),
            );
            chart.draw(data, options);
        }

        function bairro() {

            var data = google.visualization.arrayToDataTable([
                ["Bairro", "Quantidade"],
                <?php foreach ($dataBairro as $bairros) { ?>[<?php echo json_encode($bairros['bairro']); ?>, <?php echo $bairros['total']; ?>],
                <?php } ?>
            ]);

            var options = {
                title: "Bairros que mais coletam",
            };
            var chart = new google.visualization.ColumnChart(
                document.getElementById("bairro"),
            );
            chart.draw(data, options);
        }

        function data() {

            var data = google.visualization.arrayToDataTable([
                ["Data", "Quantidade"],
                <?php foreach ($dataData as $data) { ?>[<?php echo json_encode($mes[$data['data'] - 1]); ?>, <?php echo $data['total']; ?>],
                <?php } ?>
            ]);

            var options = {
                title: "Dados de coleta por mês",
            };
            var chart = new google.visualization.ColumnChart(
                document.getElementById("data"),
            );
            chart.draw(data, options);
        }
    </script>
    <title>Document</title>
</head>

<body>
    <header>
        <ul class="nav nav-underline justify-content-center">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="calendario.php">Calendário</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="login.php">Sair</a>
            </li>
        </ul>
    </header>
    <div>
        <div>

        </div>
        <div>

        </div>
    </div>
    <div>
        <div id="pizza" style="width: 500px; height: 500px;"></div>
        <div id="coluna" style="width: 500px; height: 300px;"></div>
        <div id="bairro" style="width: 500px; height: 300px;"></div>
        <div id="data" style="width: 500px; height: 300px;"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>