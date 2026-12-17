<?php
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';

$locais = $bd->query("SELECT l.id, l.nome, l.zona, l.morada, COUNT(e.id) AS total FROM locais l LEFT JOIN eventos e ON e.local_id = l.id AND e.estado = 'aprovado' AND e.data >= date('now') GROUP BY l.id ORDER BY l.nome")->fetchAll();

$escolhido = $locais[0] ?? null;
$id = (int) ($_GET['local'] ?? 0);
foreach ($locais as $local) {
    if ((int) $local['id'] === $id) {
        $escolhido = $local;
    }
}

$pesquisa = $escolhido ? urlencode($escolhido['nome'] . ', Coimbra, Portugal') : urlencode('Coimbra, Portugal');

$titulo = 'Mapa';
$pagina = 'mapa';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">
    <nav class="text-sm text-slate-500" aria-label="Caminho">
      <span><a href="index.php" class="hover:underline">Início</a> <span aria-hidden="true">/</span> <span class="text-slate-900">Mapa</span></span>
    </nav>

    <div class="space-y-1">
      <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Onde acontece</p>
      <h1 class="text-3xl sm:text-4xl tracking-tight">Mapa de Coimbra</h1>
      <p class="text-slate-500">Escolhe um local para o ver no mapa e saber que eventos lá se realizam.</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-3 items-start">
      <ul class="rounded-lg border border-slate-200 bg-white divide-y divide-slate-200">
<?php foreach ($locais as $local): ?>
        <li>
          <a href="mapa.php?local=<?= (int) $local['id'] ?>" class="block px-4 py-3 hover:bg-slate-50<?= $escolhido && $escolhido['id'] === $local['id'] ? ' menu-ativo' : '' ?>">
            <span class="block font-semibold"><?= e($local['nome']) ?></span>
            <span class="block text-sm text-slate-500"><?= e($local['zona']) ?> · <?= (int) $local['total'] ?> <?= (int) $local['total'] === 1 ? 'evento' : 'eventos' ?></span>
          </a>
        </li>
<?php endforeach; ?>
      </ul>

      <div class="lg:col-span-2 space-y-4">
        <iframe title="Mapa de <?= e($escolhido['nome'] ?? 'Coimbra') ?>" src="https://www.google.com/maps?q=<?= $pesquisa ?>&output=embed" class="w-full h-96 rounded-lg border border-slate-200" loading="lazy"></iframe>
<?php if ($escolhido): ?>
        <div class="space-y-2">
          <h2 class="text-2xl"><?= e($escolhido['nome']) ?></h2>
<?php if ($escolhido['morada']): ?>
          <p class="text-slate-600"><?= e($escolhido['morada']) ?></p>
<?php endif; ?>
          <a href="eventos.php?zona=<?= urlencode($escolhido['zona']) ?>" class="inline-block font-semibold hover:underline">Ver eventos nesta zona</a>
        </div>
<?php endif; ?>
      </div>
    </div>

    <div class="pt-4 border-t border-slate-200">
      <a href="index.php" class="inline-block rounded-full menu-ativo font-semibold px-3 py-1">← Voltar</a>
    </div>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
