<?php
$ligacoes = [
    'index' => ['index.php', 'Painel'],
    'eventos' => ['eventos.php', 'Eventos'],
    'oportunidades' => ['oportunidades.php', 'Oportunidades'],
    'candidaturas' => ['candidaturas.php', 'Candidaturas'],
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titulo) ?> · Gestão Coimbra 360</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500&family=Public+Sans:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="../css/output.css">
  <link rel="stylesheet" href="../css/coimbra.css">
</head>
<body class="fundo-creme texto-grafite antialiased">

  <header class="bg-white border-b border-slate-200">
    <div class="mx-auto max-w-6xl px-4 py-4 grid gap-3 md:grid-cols-[auto_1fr_auto] items-center">
      <a href="index.php"><img src="../imagens/logo/coimbra-360.png" width="140" height="40" alt="Coimbra 360, painel de gestão" class="logo"></a>
      <nav aria-label="Gestão">
<?php foreach ($ligacoes as $chave => $ligacao): ?>
        <a href="<?= $ligacao[0] ?>"<?= $chave === $pagina ? ' aria-current="page"' : '' ?> class="inline-block px-3 py-1.5 text-sm link-menu <?= $chave === $pagina ? 'link-ativo font-medium' : 'texto-grafite hover:text-slate-900' ?>"><?= $ligacao[1] ?></a>
<?php endforeach; ?>
      </nav>
      <p class="text-sm">
        <a href="../index.php" class="hover:underline">Ver site</a>
        <span class="mx-2 text-slate-300" aria-hidden="true">|</span>
        <a href="sair.php" class="font-semibold hover:underline">Sair</a>
      </p>
    </div>
  </header>