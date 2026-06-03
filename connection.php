<?php
    //Variáveis de conexão com o banco de dados.
    $host = "localhost";
    $user = "root";
    $password = "root";
    $database = "gestaoColeta";

    //Comando de conexão com o banco de dados.
    $connect = mysqli_connect($host, $user, $password, $database);

    //Retorna o código do erro de conexão com o banco de dados.
    if (!$connect) {
        print("Falha na conexão com o banco de dados... Codigo do erro: " . mysqli_connect_errno());
    }