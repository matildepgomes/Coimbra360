<?php
require dirname(__DIR__, 2) . '/inc/sessao.php';

if (empty($_SESSION['admin'])) {
    header('Location: entrar.php');
    exit;
}
