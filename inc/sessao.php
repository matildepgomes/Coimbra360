<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function mensagem_guardar($texto)
{
    $_SESSION['mensagem'] = $texto;
}

function mensagem_ler()
{
    $texto = $_SESSION['mensagem'] ?? '';
    unset($_SESSION['mensagem']);
    return $texto;
}
