<?php
session_start();

function verificarSessao()
{
    if (!isset($_SESSION['usuario']) || empty($_SESSION['usuario'])) {
        session_destroy();

        header('Location: ../../index.php');
        exit();
    }
    return true;
}

function fazerLogout()
{
    $_SESSION = array();
    session_destroy();

    header('Location: ../../../index.php');
    exit();
}

verificarSessao();
