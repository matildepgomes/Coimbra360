<?php
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/sessao.php';
require __DIR__ . '/inc/funcoes.php';
require __DIR__ . '/inc/cartao-evento.php';

$id = (int) ($_GET['id'] ?? 0);

$consulta = $bd->prepare(SQL_EVENTOS . " WHERE e.id = :id AND e.estado = 'aprovado'");
$consulta->execute([':id' => $id]);
$evento = $consulta->fetch();

if (!$evento) {
    http_response_code(404);
    $titulo = 'Evento não encontrado';
    $pagina = 'eventos';
    require __DIR__ . '/inc/cabecalho.php';
?>
  <main class="mx-auto max-w-6xl px-4 py-8 space-y-4">
    <h1 class="text-3xl">Evento não encontrado</h1>
    <p class="text-slate-600">Este evento não existe ou ainda não foi publicado.</p>
    <a href="eventos.php" class="inline-block rounded botao-escuro font-semibold px-4 py-2">Ver todos os eventos</a>
  </main>
<?php
    require __DIR__ . '/inc/rodape.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $favoritos = $_SESSION['favoritos'] ?? [];
    if (in_array($id, $favoritos)) {
        $favoritos = array_values(array_diff($favoritos, [$id]));
    } else {
        $favoritos[] = $id;
    }
    $_SESSION['favoritos'] = $favoritos;
    header('Location: evento.php?id=' . $id);
    exit;
}

$e_favorito = in_array($id, $_SESSION['favoritos'] ?? []);

$consulta = $bd->prepare('SELECT * FROM sugestoes WHERE local_id = :local ORDER BY tipo, distancia_m');
$consulta->execute([':local' => $evento['local_id']]);
$sugestoes = $consulta->fetchAll();

$consulta = $bd->prepare(SQL_EVENTOS . " WHERE e.estado = 'aprovado' AND e.data >= :hoje AND e.id != :id ORDER BY e.data, e.hora LIMIT 3");
$consulta->execute([':hoje' => date('Y-m-d'), ':id' => $id]);
$outros = $consulta->fetchAll();

$paragrafos = explode("\n", $evento['descricao']);
$imagem = $evento['imagem'] ?: 'imagens/coimbra-vista.jpg';

$titulo = $evento['titulo'];
$pagina = 'eventos';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">

    <nav class="text-sm text-slate-500" aria-label="Caminho">
      <span><a href="index.php" class="hover:underline">Início</a> <span aria-hidden="true">/</span> <a href="eventos.php" class="hover:underline">Eventos</a> <span aria-hidden="true">/</span> <a href="eventos.php?categoria=<?= (int) $evento['categoria_id'] ?>" class="hover:underline"><?= e($evento['categoria']) ?></a> <span aria-hidden="true">/</span> <span class="text-slate-900"><?= e($evento['titulo']) ?></span></span>
    </nav>

    <div class="space-y-2">
      <p class="text-xs uppercase tracking-widest font-semibold texto-terracota"><?= e($evento['categoria']) ?><?= $evento['subcategoria'] ? ' · ' . e($evento['subcategoria']) : '' ?></p>
      <h1 class="titulo-evento"><?= e($evento['titulo']) ?></h1>
    </div>

    <img src="<?= e($imagem) ?>" alt="<?= e($evento['titulo']) ?>" class="foto-evento">

    <div class="grid gap-8 lg:grid-cols-[1fr_20rem] items-start">
      <article class="min-w-0 space-y-6">
<?php foreach ($paragrafos as $posicao => $paragrafo): ?>
        <p class="<?= $posicao === 0 ? 'text-lg' : 'text-slate-600' ?>"><?= e($paragrafo) ?></p>
<?php endforeach; ?>
        <dl class="border-t border-slate-200">
          <div class="linha-info border-b border-slate-200">
            <dt class="text-xs uppercase tracking-widest font-semibold text-slate-500">Data</dt>
            <dd><?= e(ucfirst(data_extenso($evento['data']))) ?></dd>
          </div>
          <div class="linha-info border-b border-slate-200">
            <dt class="text-xs uppercase tracking-widest font-semibold text-slate-500">Hora</dt>
            <dd><?= e($evento['hora']) ?></dd>
          </div>
          <div class="linha-info border-b border-slate-200">
            <dt class="text-xs uppercase tracking-widest font-semibold text-slate-500">Local</dt>
            <dd><?= e($evento['local']) ?><?php if ($evento['detalhe_local']): ?><span class="block text-sm text-slate-500"><?= e($evento['detalhe_local']) ?></span><?php endif; ?></dd>
          </div>
          <div class="linha-info border-b border-slate-200">
            <dt class="text-xs uppercase tracking-widest font-semibold text-slate-500">Preço</dt>
            <dd><?= formatar_preco($evento['preco'], $evento['preco_desde']) ?></dd>
          </div>
          <div class="linha-info border-b border-slate-200">
            <dt class="text-xs uppercase tracking-widest font-semibold text-slate-500">Organização</dt>
            <dd><?= e($evento['organizador']) ?></dd>
          </div>
        </dl>
      </article>

      <aside class="lg:sticky lg:top-24 rounded-lg fundo-areia p-4 space-y-2">
        <h2 class="text-2xl"><?= formatar_preco($evento['preco'], $evento['preco_desde']) ?></h2>
        <p class="text-sm text-slate-600"><?= e(ucfirst(DIAS_SEMANA[date('w', strtotime($evento['data']))])) ?>, <?= e($evento['hora']) ?> · <?= e($evento['local']) ?></p>
<?php if ($evento['link_bilhetes']): ?>
        <a href="<?= e($evento['link_bilhetes']) ?>" rel="noopener" target="_blank" class="block rounded botao-terracota-claro font-semibold px-4 py-2 text-center">Bilhetes no site oficial ↗</a>
<?php endif; ?>
        <form action="evento.php?id=<?= $id ?>" method="post">
          <button type="submit" class="block w-full rounded border border-slate-900 bg-white font-semibold px-4 py-2 hover:bg-slate-100 cursor-pointer"><?= $e_favorito ? '♥ Remover dos favoritos' : '♡ Guardar nos favoritos' ?></button>
        </form>
      </aside>
    </div>

<?php if ($sugestoes): ?>
    <section class="space-y-4">
      <div class="space-y-1">
        <h2 class="text-3xl">Perto do evento</h2>
        <p class="text-slate-500">Sugestões a poucos minutos de <?= e($evento['local']) ?>.</p>
      </div>
<?php $tipo_atual = ''; ?>
<?php foreach ($sugestoes as $sugestao): ?>
<?php if ($sugestao['tipo'] !== $tipo_atual): ?>
<?php if ($tipo_atual !== ''): ?>
      </ul>
<?php endif; ?>
<?php $tipo_atual = $sugestao['tipo']; ?>
      <h3 class="text-xl border-b border-slate-300 py-2"><?= e($tipo_atual) ?></h3>
      <ul class="grid gap-x-6 md:grid-cols-2">
<?php endif; ?>
        <li class="py-4 space-y-1 border-b border-slate-200">
          <div class="grid grid-cols-[1fr_auto] gap-x-3 items-baseline">
            <h3 class="text-lg"><?= e($sugestao['nome']) ?></h3>
            <span class="text-xs text-slate-500 tabular-nums"><?= (int) $sugestao['distancia_m'] ?> m · <?= max(1, (int) round($sugestao['distancia_m'] / 80)) ?> min a pé</span>
          </div>
          <p class="text-sm text-slate-600"><?= e($sugestao['descricao']) ?></p>
        </li>
<?php endforeach; ?>
      </ul>
    </section>
<?php endif; ?>

<?php if ($outros): ?>
    <section class="space-y-6">
      <div class="cabecalho-seccao">
        <div class="space-y-1">
          <h2 class="text-3xl">Também em Coimbra</h2>
          <p class="text-slate-500">Outros eventos dos próximos dias.</p>
        </div>
        <a href="eventos.php" class="text-sm font-semibold hover:underline">Ver agenda completa →</a>
      </div>
      <ul class="grid gap-6 sm:grid-cols-3">
<?php foreach ($outros as $outro): ?>
        <li><?php cartao_evento($outro); ?></li>
<?php endforeach; ?>
      </ul>
    </section>
<?php endif; ?>
    <div class="pt-4 border-t border-slate-200">
      <a href="eventos.php" class="inline-block rounded-full menu-ativo font-semibold px-3 py-1">← Voltar</a>
    </div>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>