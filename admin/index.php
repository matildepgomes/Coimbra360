<?php
require dirname(__DIR__) . '/bd/ligacao.php';
require dirname(__DIR__) . '/inc/funcoes.php';
require __DIR__ . '/inc/so-admin.php';

$eventos_pendentes = $bd->query("SELECT COUNT(*) FROM eventos WHERE estado = 'pendente'")->fetchColumn();
$eventos_aprovados = $bd->query("SELECT COUNT(*) FROM eventos WHERE estado = 'aprovado'")->fetchColumn();
$oportunidades_pendentes = $bd->query("SELECT COUNT(*) FROM oportunidades WHERE estado = 'pendente'")->fetchColumn();
$oportunidades_abertas = $bd->query("SELECT COUNT(*) FROM oportunidades WHERE estado = 'aberta'")->fetchColumn();
$candidaturas = $bd->query('SELECT COUNT(*) FROM candidaturas')->fetchColumn();

$titulo = 'Painel';
$pagina = 'index';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="text-3xl sm:text-4xl tracking-tight">Painel de gestão</h1>
      <p class="text-slate-500">Resumo do que está à espera de validação.</p>
    </div>

    <ul class="grid gap-6 sm:grid-cols-3">
      <li class="rounded-lg border border-slate-200 bg-white p-6 space-y-2">
        <p class="text-xs uppercase tracking-widest font-semibold text-slate-500">Eventos</p>
        <p class="dia"><?= (int) $eventos_pendentes ?> <span class="text-base font-sans">por validar</span></p>
        <p class="text-sm text-slate-500"><?= (int) $eventos_aprovados ?> publicados</p>
        <a href="eventos.php" class="block text-sm font-semibold hover:underline">Gerir eventos →</a>
      </li>
      <li class="rounded-lg border border-slate-200 bg-white p-6 space-y-2">
        <p class="text-xs uppercase tracking-widest font-semibold text-slate-500">Oportunidades</p>
        <p class="dia"><?= (int) $oportunidades_pendentes ?> <span class="text-base font-sans">por validar</span></p>
        <p class="text-sm text-slate-500"><?= (int) $oportunidades_abertas ?> abertas</p>
        <a href="oportunidades.php" class="block text-sm font-semibold hover:underline">Gerir oportunidades →</a>
      </li>
      <li class="rounded-lg border border-slate-200 bg-white p-6 space-y-2">
        <p class="text-xs uppercase tracking-widest font-semibold text-slate-500">Candidaturas</p>
        <p class="dia"><?= (int) $candidaturas ?> <span class="text-base font-sans">recebidas</span></p>
        <a href="candidaturas.php" class="block text-sm font-semibold hover:underline">Ver candidaturas →</a>
      </li>
    </ul>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
