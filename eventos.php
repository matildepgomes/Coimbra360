<?php
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';
require __DIR__ . '/inc/cartao-evento.php';

$hoje = date('Y-m-d');
$amanha = date('Y-m-d', strtotime('+1 day'));

$q = trim($_GET['q'] ?? '');
$periodo = $_GET['periodo'] ?? '';
$dia = $_GET['dia'] ?? '';
$categoria = (int) ($_GET['categoria'] ?? 0);
$zona = $_GET['zona'] ?? '';
$preco = $_GET['preco'] ?? '';

if (!in_array($periodo, ['hoje', 'amanha', 'fim-de-semana', '7dias'])) {
    $periodo = '';
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dia)) {
    $dia = '';
}

$onde = ["e.estado = 'aprovado'"];
$valores = [];

if ($dia !== '') {
    $onde[] = 'e.data = :dia';
    $valores[':dia'] = $dia;
} elseif ($periodo === 'hoje') {
    $onde[] = 'e.data = :dia';
    $valores[':dia'] = $hoje;
} elseif ($periodo === 'amanha') {
    $onde[] = 'e.data = :dia';
    $valores[':dia'] = $amanha;
} elseif ($periodo === 'fim-de-semana') {
    [$sabado, $domingo] = fim_de_semana();
    $onde[] = 'e.data BETWEEN :de AND :ate';
    $valores[':de'] = $sabado;
    $valores[':ate'] = $domingo;
} elseif ($periodo === '7dias') {
    $onde[] = 'e.data BETWEEN :de AND :ate';
    $valores[':de'] = $hoje;
    $valores[':ate'] = date('Y-m-d', strtotime('+6 days'));
} else {
    $onde[] = 'e.data >= :hoje';
    $valores[':hoje'] = $hoje;
}

if ($q !== '') {
    $onde[] = '(e.titulo LIKE :q OR e.descricao LIKE :q OR e.subcategoria LIKE :q)';
    $valores[':q'] = '%' . $q . '%';
}
if ($categoria > 0) {
    $onde[] = 'e.categoria_id = :categoria';
    $valores[':categoria'] = $categoria;
}
if ($zona !== '') {
    $onde[] = 'l.zona = :zona';
    $valores[':zona'] = $zona;
}
if ($preco === 'gratis') {
    $onde[] = 'e.preco = 0';
} elseif (is_numeric($preco)) {
    $onde[] = 'e.preco <= :preco_max';
    $valores[':preco_max'] = (float) $preco;
}

$consulta = $bd->prepare(SQL_EVENTOS . ' WHERE ' . implode(' AND ', $onde) . ' ORDER BY e.data, e.hora');
$consulta->execute($valores);
$eventos = $consulta->fetchAll();

$por_dia = [];
foreach ($eventos as $evento) {
    $por_dia[$evento['data']][] = $evento;
}

$categorias = $bd->query('SELECT id, nome FROM categorias ORDER BY id')->fetchAll();
$zonas = $bd->query('SELECT DISTINCT zona FROM locais ORDER BY zona')->fetchAll(PDO::FETCH_COLUMN);

$mes = $_GET['mes'] ?? date('Y-m');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes) || $mes < date('Y-m')) {
    $mes = date('Y-m');
}
$primeiro_dia = strtotime($mes . '-01');
$dias_no_mes = (int) date('t', $primeiro_dia);
$posicao_do_dia_1 = (int) date('N', $primeiro_dia) - 1;
$mes_anterior = date('Y-m', strtotime('-1 month', $primeiro_dia));
$mes_seguinte = date('Y-m', strtotime('+1 month', $primeiro_dia));

$consulta = $bd->prepare("SELECT DISTINCT data FROM eventos WHERE estado = 'aprovado' AND data BETWEEN :de AND :ate");
$consulta->execute([':de' => $mes . '-01', ':ate' => $mes . '-31']);
$dias_com_eventos = $consulta->fetchAll(PDO::FETCH_COLUMN);

$celulas = array_fill(0, $posicao_do_dia_1, null);
for ($numero = 1; $numero <= $dias_no_mes; $numero++) {
    $celulas[] = $numero;
}
$celulas = array_pad($celulas, (int) (ceil(count($celulas) / 7) * 7), null);
$semanas = array_chunk($celulas, 7);

$titulo = 'Eventos';
$pagina = 'eventos';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">

    <nav class="text-sm text-slate-500" aria-label="Caminho">
      <span><a href="index.php" class="hover:underline">Início</a> <span aria-hidden="true">/</span> <span class="text-slate-900">Eventos</span></span>
    </nav>

    <div class="space-y-1">
      <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Agenda</p>
      <h1 class="text-3xl sm:text-4xl tracking-tight">Eventos em Coimbra</h1>
      <p class="text-slate-500">Da música ao desporto, das feiras às conferências, dia a dia.</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-4 items-start">

      <form action="eventos.php" method="get" class="rounded-lg border border-slate-200 bg-white p-5 space-y-4">
        <div class="space-y-1">
          <label for="f-texto" class="block text-sm font-medium">Pesquisar</label>
          <input id="f-texto" name="q" type="search" value="<?= e($q) ?>" placeholder="ex.: fado" class="campo">
        </div>
        <fieldset class="space-y-2">
          <legend class="text-xs uppercase tracking-widest font-semibold text-slate-500 mb-2">Quando</legend>
          <div class="grid grid-cols-2 gap-2">
            <?php chip('periodo', '', 'Qualquer dia', $periodo === ''); ?>
            <?php chip('periodo', 'hoje', 'Hoje', $periodo === 'hoje'); ?>
            <?php chip('periodo', 'amanha', 'Amanhã', $periodo === 'amanha'); ?>
            <?php chip('periodo', 'fim-de-semana', 'Fim de semana', $periodo === 'fim-de-semana'); ?>
            <?php chip('periodo', '7dias', 'Próximos 7 dias', $periodo === '7dias'); ?>
          </div>
        </fieldset>
        <div class="space-y-1">
          <label for="f-categoria" class="block text-sm font-medium">Categoria</label>
          <select id="f-categoria" name="categoria" class="campo">
            <option value="">Todas as categorias</option>
<?php foreach ($categorias as $item): ?>
            <option value="<?= (int) $item['id'] ?>"<?= $categoria === (int) $item['id'] ? ' selected' : '' ?>><?= e($item['nome']) ?></option>
<?php endforeach; ?>
          </select>
        </div>
        <div class="space-y-1">
          <label for="f-zona" class="block text-sm font-medium">Zona</label>
          <select id="f-zona" name="zona" class="campo">
            <option value="">Toda a cidade</option>
<?php foreach ($zonas as $item): ?>
            <option value="<?= e($item) ?>"<?= $zona === $item ? ' selected' : '' ?>><?= e($item) ?></option>
<?php endforeach; ?>
          </select>
        </div>
        <div class="space-y-1">
          <label for="f-preco" class="block text-sm font-medium">Preço</label>
          <select id="f-preco" name="preco" class="campo">
            <option value="">Qualquer preço</option>
            <option value="gratis"<?= $preco === 'gratis' ? ' selected' : '' ?>>Só gratuitos</option>
            <option value="15"<?= $preco === '15' ? ' selected' : '' ?>>Até 15 €</option>
            <option value="30"<?= $preco === '30' ? ' selected' : '' ?>>Até 30 €</option>
          </select>
        </div>
<?php if ($dia !== ''): ?>
        <input type="hidden" name="dia" value="<?= e($dia) ?>">
        <p class="text-sm text-slate-600">Dia escolhido: <?= e(data_extenso($dia)) ?></p>
<?php endif; ?>
        <button type="submit" class="block w-full rounded botao-escuro font-semibold py-2 cursor-pointer">Filtrar</button>
        <a href="eventos.php" class="block text-center text-sm text-slate-600 hover:underline">Limpar filtros</a>

        <div class="border-t border-slate-200 pt-4 space-y-2">
          <p class="text-xs uppercase tracking-widest font-semibold text-slate-500">Ou escolhe o dia</p>
          <div class="grid grid-cols-[auto_1fr_auto] items-center text-center">
<?php if ($mes > date('Y-m')): ?>
            <a href="eventos.php?mes=<?= $mes_anterior ?>" class="px-2">‹<span class="sr-only">Mês anterior</span></a>
<?php else: ?>
            <span class="text-slate-400 px-2" aria-hidden="true">‹</span>
<?php endif; ?>
            <p class="text-lg mes-calendario"><?= e(ucfirst(MESES[(int) date('n', $primeiro_dia) - 1])) ?> <?= date('Y', $primeiro_dia) ?></p>
            <a href="eventos.php?mes=<?= $mes_seguinte ?>" class="px-2">›<span class="sr-only">Mês seguinte</span></a>
          </div>
          <table class="w-full text-sm text-center">
            <thead>
              <tr>
<?php foreach (['S', 'T', 'Q', 'Q', 'S', 'S', 'D'] as $letra): ?>
                <th scope="col" class="py-1 text-xs font-semibold text-slate-500"><?= $letra ?></th>
<?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
<?php foreach ($semanas as $semana): ?>
              <tr>
<?php foreach ($semana as $numero): ?>
<?php if ($numero === null): ?>
                <td class="celula-dia"></td>
<?php else: ?>
<?php
    $data = $mes . '-' . sprintf('%02d', $numero);
    $classes = 'dia-calendario';
    if ($data === $hoje) {
        $classes .= ' dia-hoje';
    }
    if ($data === $dia) {
        $classes .= ' dia-escolhido';
    }
?>
<?php if ($data < $hoje): ?>
                <td class="celula-dia text-slate-400"><?= $numero ?></td>
<?php else: ?>
                <td class="celula-dia"><a href="eventos.php?dia=<?= $data ?>" class="<?= $classes ?>"><?= $numero ?><?php if (in_array($data, $dias_com_eventos)): ?><span class="ponto-evento"></span><?php endif; ?></a></td>
<?php endif; ?>
<?php endif; ?>
<?php endforeach; ?>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </form>

      <div class="lg:col-span-3 space-y-8">
        <p class="text-sm text-slate-500"><?= count($eventos) ?> <?= count($eventos) === 1 ? 'evento' : 'eventos' ?> · por ordem cronológica</p>
<?php if (!$eventos): ?>
        <p class="rounded-lg border border-slate-200 bg-white p-6 text-slate-600">Não encontrámos eventos com estes filtros. Experimenta <a href="eventos.php" class="font-semibold hover:underline">limpar os filtros</a>.</p>
<?php endif; ?>
<?php foreach ($por_dia as $data => $do_dia): ?>
        <section class="space-y-4">
          <div class="cabecalho-seccao">
            <h2 class="text-2xl"><?= $data === $hoje ? 'Hoje, ' . e(data_extenso($data)) : e(ucfirst(data_extenso($data))) ?></h2>
            <p class="text-sm text-slate-500"><?= count($do_dia) ?> <?= count($do_dia) === 1 ? 'evento' : 'eventos' ?></p>
          </div>
          <ul class="grid gap-6 sm:grid-cols-2">
<?php foreach ($do_dia as $evento): ?>
            <li><?php cartao_evento($evento); ?></li>
<?php endforeach; ?>
          </ul>
        </section>
<?php endforeach; ?>
      </div>
    </div>
    <div class="pt-4 border-t border-slate-200">
      <a href="index.php" class="inline-block rounded-full menu-ativo font-semibold px-3 py-1">← Voltar</a>
    </div>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>