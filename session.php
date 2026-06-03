<?php
    //Verifica se a sessão de usuário existe.
    if(!isset($_SESSION)){

        //Caso não exista, inicia uma sessão.
        session_start();

        //Verifica se o usuário não fez login.
        if(!isset($_SESSION['user'])){

            //Caso não tenha feito o login, redireciona para o login.
            header("location: login.php");
        }/* else if ($_SESSION['user'][1] === 2){

            //Caso o usuário seja um administrador, redireciona para a página de administração.
            header("location: admin.php");
        }else if ($_SESSION['user'][1] === 1){

            //Caso o usuário seja uma cooperativa, redireciona para a página de cooperativa.
            header("location: cooperativa.php");
        }else if ($_SESSION['user'][1] === 0){

            //Caso o usuário seja um cliente, redireciona para a página de cliente.
            header("location: index.php");
        } */
    }
