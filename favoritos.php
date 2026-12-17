<?php
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/sessao.php';
require __DIR__ . '/inc/funcoes.php';
require __DIR__ . '/inc/cartao-evento.php';

$ids = array_map('intval', $_SESSION['favoritos'] ?? []);
$eventos = [];

if ($ids) {
    $marcas = implode(',', array_fill(0, count($ids), '?'));
    $consulta = $bd->prepare(SQL_EVENTOS . " WHERE e.estado = 'aprovado' AND e.id IN ($marcas) ORDER BY e.data, e.hora");
    $consulta->execute($ids);
    $eventos = $consulta->fetchAll();
}

$titulo = 'Favoritos';
$pagina = 'favoritos';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">
    <nav class="text-sm text-slate-500" aria-label="Caminho">
      <span><a href="index.php" class="hover:underline">Início</a> <span aria-hidden="true">/</span> <span class="text-slate-900">Favoritos</span></span>
    </nav>

    <div class="space-y-1">
      <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Guardados</p>
      <h1 class="text-3xl sm:text-4xl tracking-tight">Os teus favoritos</h1>
      <p class="text-slate-500">Os eventos que guardaste ficam aqui enquanto o navegador estiver aberto.</p>
    </div>

<?php if (!$eventos): ?>
    <p class="rounded-lg border border-slate-200 bg-white p-6 text-slate-600">Ainda não guardaste nenhum evento. Abre um evento e carrega em “Guardar nos favoritos”. <a href="eventos.php" class="font-semibold hover:underline">Ver agenda</a></p>
<?php else: ?>
    <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($eventos as $evento): ?>
      <li><?php cartao_evento($evento); ?></li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
    <div class="pt-4 border-t border-slate-200">
      <a href="index.php" class="inline-block rounded-full menu-ativo font-semibold px-3 py-1">← Voltar</a>
    </div>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
