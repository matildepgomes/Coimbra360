<?php
$ligacoes = [
    'index' => ['index.php', 'Início'],
    'eventos' => ['eventos.php', 'Eventos'],
    'descobrir' => ['descobrir.php', 'Explorar Coimbra'],
    'mapa' => ['mapa.php', 'Mapa'],
    'trabalhar' => ['trabalhar.php', 'Trabalhar em Eventos'],
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titulo) ?> · Coimbra 360</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500&family=Public+Sans:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="css/output.css">
  <link rel="stylesheet" href="css/coimbra.css">
  <script src="js/menu.js" defer></script>
<?php if (!empty($scripts)): ?>
<?php foreach ($scripts as $script): ?>
  <script src="js/<?= e($script) ?>" defer></script>
<?php endforeach; ?>
<?php endif; ?>
</head>
<body class="fundo-creme texto-grafite antialiased">

  <header class="sticky top-0 z-30 bg-white border-b border-slate-200">
    <div class="mx-auto max-w-6xl px-4 py-4 grid grid-cols-2 md:grid-cols-[auto_1fr] items-center gap-x-4 gap-y-3">
      <a href="index.php">
        <img src="imagens/logo/coimbra-360.png" width="140" height="40" alt="Coimbra 360, página inicial" class="logo">
      </a>
      <button type="button" id="menu-botao" aria-expanded="false" aria-controls="menu-principal" class="justify-self-end md:hidden rounded border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-100 aria-expanded:bg-slate-900 aria-expanded:text-white aria-expanded:border-slate-900">
        <span id="menu-icone" aria-hidden="true">☰</span> Menu
      </button>
      <nav id="menu-principal" class="hidden md:block col-span-2 md:col-span-1 md:justify-self-end">
        <ul class="md:flex md:items-center gap-1 text-sm border-t border-slate-200 pt-3 md:border-0 md:pt-0">
<?php foreach ($ligacoes as $chave => $ligacao): ?>
<?php if ($chave === $pagina): ?>
          <li><a href="<?= $ligacao[0] ?>" aria-current="page" class="inline-block px-3 py-1.5 link-menu link-ativo font-medium"><?= $ligacao[1] ?></a></li>
<?php else: ?>
          <li><a href="<?= $ligacao[0] ?>" class="inline-block px-3 py-1.5 link-menu font-medium texto-grafite hover:text-slate-900"><?= $ligacao[1] ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
          <li><a href="favoritos.php"<?= $pagina === 'favoritos' ? ' aria-current="page"' : '' ?> class="block rounded-full px-3 py-1.5 text-lg hover:bg-slate-100">♡<span class="sr-only">Favoritos</span></a></li>
          <li><a href="publicar.php"<?= $pagina === 'publicar' ? ' aria-current="page"' : '' ?> class="block rounded-full px-5 py-2 botao-escuro font-semibold">Publicar evento</a></li>
        </ul>
      </nav>
    </div>
  </header>