<?php
require dirname(__DIR__) . '/inc/sessao.php';

unset($_SESSION['admin']);
session_regenerate_id(true);

header('Location: entrar.php');
exit;