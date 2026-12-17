<?php
if (PHP_SAPI !== 'cli') {
    exit('Executar na linha de comandos: php bd/criar-bd.php');
}

$ficheiro = __DIR__ . '/coimbra360.sqlite';

if (file_exists($ficheiro)) {
    unlink($ficheiro);
}

$bd = new PDO('sqlite:' . $ficheiro);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$bd->exec(file_get_contents(__DIR__ . '/esquema.sql'));
$bd->exec(file_get_contents(__DIR__ . '/dados.sql'));
$bd->exec(file_get_contents(__DIR__ . '/dados-reais.sql'));

echo "Base de dados criada.\n";
