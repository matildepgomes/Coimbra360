<?php
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';

$guias = $bd->query('SELECT * FROM guias ORDER BY id')->fetchAll();
$destaque = $bd->query('SELECT * FROM guias WHERE destaque = 1 ORDER BY id LIMIT 1')->fetch();
$roteiro = [];
if ($destaque) {
    $consulta = $bd->prepare('SELECT momento, texto FROM roteiro WHERE guia_id = :guia ORDER BY id');
    $consulta->execute([':guia' => $destaque['id']]);
    $roteiro = $consulta->fetchAll();
}
$lugares = $bd->query('SELECT * FROM lugares ORDER BY id')->fetchAll();

$titulo = 'Explorar Coimbra';
$pagina = 'descobrir';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-10">
    <nav class="text-sm text-slate-500" aria-label="Caminho">
      <span><a href="index.php" class="hover:underline">Início</a> <span aria-hidden="true">/</span> <span class="text-slate-900">Explorar Coimbra</span></span>
    </nav>

    <div class="space-y-1">
      <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Guias</p>
      <h1 class="text-3xl sm:text-4xl tracking-tight">Explorar Coimbra</h1>
      <p class="text-slate-500">Guias escritos para quem vive cá e para quem está de passagem, e os lugares que não podes perder.</p>
    </div>

<?php if ($destaque): ?>
    <section class="rounded-lg overflow-hidden border border-slate-200 bg-white grid lg:grid-cols-2">
      <img src="<?= e($destaque['imagem']) ?>" alt="Coimbra vista da margem do Mondego" class="foto-faixa">
      <div class="p-6 space-y-3 self-center">
        <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Roteiro em destaque</p>
        <h2 class="text-3xl"><?= e($destaque['titulo']) ?></h2>
        <p class="text-slate-600"><?= e($destaque['texto']) ?></p>
        <ul class="divide-y divide-slate-200 border-y border-slate-200 text-sm">
<?php foreach ($roteiro as $passo): ?>
          <li class="py-2"><span class="font-semibold"><?= e($passo['momento']) ?>:</span> <?= e($passo['texto']) ?></li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>
<?php endif; ?>

    <section class="space-y-6">
      <div class="cabecalho-seccao">
        <div class="space-y-1">
          <h2 class="text-3xl">Todos os guias</h2>
          <p class="text-slate-500">Escolhe um tema e descobre a cidade ao teu ritmo.</p>
        </div>
      </div>
      <ul class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
<?php foreach ($guias as $guia): ?>
        <li class="space-y-3">
          <img src="<?= e($guia['imagem']) ?>" alt="" class="foto-cartao">
          <p class="text-xs uppercase tracking-widest font-semibold texto-terracota"><?= e($guia['tema']) ?></p>
          <h3 class="text-2xl leading-tight"><?= e($guia['titulo']) ?></h3>
          <p class="text-sm text-slate-500"><?= e($guia['resumo']) ?></p>
        </li>
<?php endforeach; ?>
      </ul>
    </section>

    <section class="space-y-6">
      <div class="cabecalho-seccao">
        <div class="space-y-1">
          <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Lugares</p>
          <h2 class="text-3xl">O que visitar em Coimbra</h2>
          <p class="text-slate-500">Monumentos, jardins e museus da Alta, da Baixa e de Santa Clara.</p>
        </div>
      </div>
      <ul class="grid gap-4 grid-cols-2 lg:grid-cols-4">
<?php foreach ($lugares as $lugar): ?>
        <li class="rounded-lg border border-slate-200 bg-white overflow-hidden">
          <img src="<?= e($lugar['imagem']) ?>" alt="<?= e($lugar['nome']) ?>" class="foto-categoria">
          <div class="p-4 space-y-1">
            <p class="text-xs uppercase tracking-widest font-semibold text-slate-500"><?= e($lugar['zona']) ?></p>
            <h3 class="text-lg leading-tight"><?= e($lugar['nome']) ?></h3>
            <p class="text-sm text-slate-600"><?= e($lugar['descricao']) ?></p>
          </div>
        </li>
<?php endforeach; ?>
      </ul>
    </section>
    <div class="pt-4 border-t border-slate-200">
      <a href="index.php" class="inline-block rounded-full menu-ativo font-semibold px-3 py-1">← Voltar</a>
    </div>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>