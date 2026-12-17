<?php
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';
require __DIR__ . '/inc/cartao-evento.php';

$hoje = date('Y-m-d');
$daqui_a_sete_dias = date('Y-m-d', strtotime('+6 days'));
[$sabado, $domingo] = fim_de_semana();

$consulta = $bd->prepare(SQL_EVENTOS . " WHERE e.estado = 'aprovado' AND e.data >= :hoje ORDER BY e.data, e.hora LIMIT 6");
$consulta->execute([':hoje' => $hoje]);
$agenda = $consulta->fetchAll();

$consulta = $bd->prepare("SELECT COUNT(*) FROM eventos WHERE estado = 'aprovado' AND data BETWEEN :de AND :ate");
$consulta->execute([':de' => $hoje, ':ate' => $daqui_a_sete_dias]);
$total_semana = $consulta->fetchColumn();

$consulta = $bd->prepare(SQL_EVENTOS . " WHERE e.estado = 'aprovado' AND e.data BETWEEN :de AND :ate ORDER BY e.data, e.hora LIMIT 4");
$consulta->execute([':de' => $sabado, ':ate' => $domingo]);
$fim_de_semana = $consulta->fetchAll();

$categorias = $bd->query('SELECT * FROM categorias ORDER BY id')->fetchAll();

$guias = $bd->query('SELECT * FROM guias ORDER BY destaque DESC, id')->fetchAll();
$guia_destaque = array_shift($guias);

$consulta = $bd->prepare("SELECT COUNT(*) AS total, COALESCE(SUM(vagas), 0) AS vagas FROM oportunidades WHERE estado = 'aberta' AND data >= :hoje");
$consulta->execute([':hoje' => $hoje]);
$oportunidades = $consulta->fetch();

$titulo = 'Início';
$pagina = 'index';
$scripts = ['calendario.js'];
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="space-y-10">

    <section id="destaque">
      <img src="imagens/coimbra-mondego.jpg" fetchpriority="high" alt="Coimbra vista do Mondego, com a Alta, a Universidade e a ponte de Santa Clara">   <img src="imagens/coimbra-mondego.jpg" alt="Coimbra vista do Mondego, com a Alta, a Universidade e a ponte de Santa Clara">
      <div class="destaque-sombra"></div>
      <div class="destaque-texto">
        <p class="text-xs uppercase tracking-widest font-semibold">Coimbra, <?= e(data_extenso($hoje)) ?></p>
        <h1 class="destaque-titulo">Coimbra acontece <span class="italic">aqui.</span></h1>
        <p class="destaque-descricao">Concertos, teatro, desporto, gastronomia e os lugares que fazem a cidade. Tudo o que se passa em Coimbra, reunido por quem a conhece.</p>
      </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 w-full space-y-10">

      <section class="caixa-pesquisa space-y-4">
        <form action="eventos.php" method="get" class="rounded-lg border border-slate-200 bg-white p-2 grid gap-2 sm:grid-cols-2 lg:grid-cols-4 items-center">
          <div class="space-y-1 px-3 py-2 border-b border-slate-200 md:border-0">
            <label for="q" class="block text-xs uppercase tracking-widest font-semibold text-slate-500">O que procuras?</label>
            <input id="q" name="q" type="search" placeholder="Fado, teatro, Académica…" class="campo-pesquisa focus:outline-none">
          </div>
          <div class="relative space-y-1 px-3 py-2 border-b border-slate-200 md:border-0">
            <label for="quando-botao" class="block text-xs uppercase tracking-widest font-semibold text-slate-500">Quando?</label>
            <button type="button" id="quando-botao" aria-expanded="false" aria-controls="quando-calendario" class="campo-pesquisa text-left cursor-pointer focus:outline-none">
              <span id="quando-texto">Qualquer dia</span>
              <span class="text-xs" aria-hidden="true">▾</span>
            </button>
            <input type="hidden" id="quando" name="dia" value="">

            <div id="quando-calendario" class="hidden absolute left-0 top-full z-20 mt-2 w-80 rounded-lg border border-slate-200 bg-white p-4 shadow-md">
              <div class="grid grid-cols-[auto_1fr_auto] items-center text-center">
                <button type="button" id="calendario-anterior" class="rounded-full px-3 py-1 text-lg hover:bg-slate-100 cursor-pointer">‹<span class="sr-only">Mês anterior</span></button>
                <p id="calendario-mes" class="text-xl mes-calendario"></p>
                <button type="button" id="calendario-seguinte" class="rounded-full px-3 py-1 text-lg hover:bg-slate-100 cursor-pointer">›<span class="sr-only">Mês seguinte</span></button>
              </div>
              <table class="w-full mt-2 text-sm text-center">
                <thead>
                  <tr>
<?php foreach (['S', 'T', 'Q', 'Q', 'S', 'S', 'D'] as $letra): ?>
                    <th scope="col" class="py-1 text-xs font-semibold text-slate-500"><?= $letra ?></th>
<?php endforeach; ?>
                  </tr>
                </thead>
                <tbody id="calendario-dias"></tbody>
              </table>
              <div class="grid grid-cols-2 items-center mt-3">
                <button type="button" id="calendario-limpar" class="px-2 py-1.5 text-left text-slate-500 hover:text-slate-900 cursor-pointer">Limpar</button>
                <button type="button" id="calendario-feito" class="justify-self-end rounded-full botao-escuro font-semibold px-5 py-2 cursor-pointer">Feito</button>
              </div>
            </div>
          </div>
          <div class="space-y-1 px-3 py-2">
            <label for="categoria" class="block text-xs uppercase tracking-widest font-semibold text-slate-500">Categoria</label>
            <select id="categoria" name="categoria" class="campo-pesquisa focus:outline-none">
              <option value="">Todas as categorias</option>
<?php foreach ($categorias as $categoria): ?>
              <option value="<?= (int) $categoria['id'] ?>"><?= e($categoria['nome']) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="rounded-full botao-escuro font-semibold px-5 py-2.5 cursor-pointer">⌕ Pesquisar</button>
        </form>
        <nav class="text-center text-sm" aria-label="Atalhos">
          <a href="eventos.php?periodo=hoje" class="inline-block m-1 rounded-full border border-slate-300 bg-white px-3 py-1 hover:bg-slate-100">Hoje</a>
          <a href="eventos.php?periodo=amanha" class="inline-block m-1 rounded-full border border-slate-300 bg-white px-3 py-1 hover:bg-slate-100">Amanhã</a>
          <a href="eventos.php?periodo=fim-de-semana" class="inline-block m-1 rounded-full border border-slate-300 bg-white px-3 py-1 hover:bg-slate-100">Este fim de semana</a>
          <a href="eventos.php?preco=gratis" class="inline-block m-1 rounded-full border border-slate-300 bg-white px-3 py-1 hover:bg-slate-100">Gratuitos</a>
        </nav>
      </section>

      <section class="space-y-6">
        <div class="cabecalho-seccao">
          <div class="space-y-1">
            <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Agenda</p>
            <h2 class="text-3xl">O que está a acontecer em Coimbra</h2>
            <p class="text-slate-500">Próximos 7 dias · <?= (int) $total_semana ?> eventos</p>
          </div>
          <a href="eventos.php" class="text-sm font-semibold hover:underline">Ver agenda completa →</a>
        </div>
<?php if (!$agenda): ?>
        <p class="text-slate-500">Ainda não há eventos publicados para os próximos dias.</p>
<?php else: ?>
        <div class="grid gap-6 lg:grid-cols-5">
          <div class="lg:col-span-3">
<?php cartao_evento($agenda[0], true); ?>
          </div>
          <ul class="lg:col-span-2 space-y-6">
<?php foreach (array_slice($agenda, 1, 2) as $evento): ?>
            <li><?php cartao_evento($evento); ?></li>
<?php endforeach; ?>
          </ul>
        </div>
        <ul class="grid gap-6 sm:grid-cols-3">
<?php foreach (array_slice($agenda, 3, 3) as $evento): ?>
          <li><?php cartao_evento($evento); ?></li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </section>

      <section class="space-y-6">
        <div class="cabecalho-seccao">
          <div class="space-y-1">
            <h2 class="text-3xl">Encontra o teu plano</h2>
            <p class="text-slate-500">Escolhe uma área e vê os eventos dessa categoria.</p>
          </div>
        </div>
        <ul class="grid gap-4 grid-cols-2 lg:grid-cols-5">
<?php foreach ($categorias as $categoria): ?>
          <li>
            <a href="eventos.php?categoria=<?= (int) $categoria['id'] ?>" class="block h-full rounded-lg overflow-hidden border border-slate-200 bg-white hover:shadow-md transition-shadow">
              <img src="<?= e($categoria['imagem']) ?>" alt="" class="foto-categoria">
              <div class="p-4 space-y-1 fundo-creme">
                <h3 class="text-lg leading-tight"><?= e($categoria['nome']) ?></h3>
                <p class="text-xs text-slate-500"><?= e($categoria['resumo']) ?></p>
              </div>
            </a>
          </li>
<?php endforeach; ?>
        </ul>
      </section>

      <section class="rounded-lg overflow-hidden border border-slate-200 bg-white grid lg:grid-cols-2">
        <div class="fundo-terracota-clara p-6 grid gap-4 content-center">
          <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Faz o teu plano</p>
          <h2 class="text-4xl">Não sabes o que fazer? Diz-nos o que te apetece.</h2>
          <p class="text-slate-600">Escolhe quando, o que procuras e quanto queres gastar. O Coimbra 360 mostra os eventos que combinam com isso.</p>
        </div>
        <form action="eventos.php" method="get" class="p-6 space-y-4">
          <fieldset class="space-y-2">
            <legend class="text-xs uppercase tracking-widest font-semibold text-slate-500 mb-2">Quando?</legend>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
              <?php chip('periodo', '', 'Qualquer dia', true); ?>
              <?php chip('periodo', 'hoje', 'Hoje'); ?>
              <?php chip('periodo', 'amanha', 'Amanhã'); ?>
              <?php chip('periodo', 'fim-de-semana', 'Fim de semana'); ?>
            </div>
          </fieldset>
          <fieldset class="space-y-2">
            <legend class="text-xs uppercase tracking-widest font-semibold text-slate-500 mb-2">O que te apetece?</legend>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
              <?php chip('categoria', '', 'Tudo', true); ?>
              <?php chip('categoria', '2', 'Cultura'); ?>
              <?php chip('categoria', '1', 'Música'); ?>
              <?php chip('categoria', '5', 'Comer'); ?>
              <?php chip('categoria', '9', 'Passear'); ?>
              <?php chip('categoria', '4', 'Noite'); ?>
              <?php chip('categoria', '3', 'Desporto'); ?>
            </div>
          </fieldset>
          <fieldset class="space-y-2">
            <legend class="text-xs uppercase tracking-widest font-semibold text-slate-500 mb-2">Orçamento</legend>
            <div class="grid grid-cols-3 gap-2">
              <?php chip('preco', 'gratis', 'Grátis'); ?>
              <?php chip('preco', '15', 'Até 15 €'); ?>
              <?php chip('preco', '', 'Indiferente', true); ?>
            </div>
          </fieldset>
          <button type="submit" class="rounded-full botao-escuro font-semibold px-5 py-2.5 cursor-pointer">Encontrar o meu plano</button>
        </form>
      </section>
    </div>

    <section class="fundo-azul py-12">
      <div class="mx-auto max-w-6xl px-4 space-y-6">
        <div class="cabecalho-seccao">
          <div class="space-y-1">
            <h2 class="text-3xl">Este fim de semana</h2>
            <p class="text-slate-500">Uma seleção para sábado e domingo.</p>
          </div>
          <a href="eventos.php?periodo=fim-de-semana" class="text-sm font-semibold hover:underline">Tudo para o fim de semana →</a>
        </div>
<?php if (!$fim_de_semana): ?>
        <p class="text-slate-600">Ainda não há eventos publicados para o fim de semana.</p>
<?php else: ?>
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
<?php foreach ($fim_de_semana as $evento): ?>
          <li><?php cartao_evento($evento); ?></li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 w-full space-y-10">

      <section class="space-y-6">
        <div class="cabecalho-seccao">
          <div class="space-y-1">
            <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Guias</p>
            <h2 class="text-3xl">Descobre Coimbra</h2>
            <p class="text-slate-500">Guias escritos para quem vive cá e para quem está de passagem.</p>
          </div>
          <a href="descobrir.php" class="text-sm font-semibold hover:underline">Todos os guias →</a>
        </div>
        <div class="grid gap-8 lg:grid-cols-2">
          <a href="descobrir.php" class="block space-y-3">
            <img src="<?= e($guia_destaque['imagem']) ?>" alt="" class="foto-cartao-grande">
            <p class="text-xs uppercase tracking-widest font-semibold texto-terracota"><?= e($guia_destaque['tema']) ?></p>
            <h3 class="text-3xl leading-tight"><?= e($guia_destaque['titulo']) ?></h3>
            <p class="text-slate-500"><?= e($guia_destaque['resumo']) ?></p>
          </a>
          <ul class="divide-y divide-slate-200 border-y border-slate-200">
<?php foreach ($guias as $guia): ?>
            <li>
              <a href="descobrir.php" class="py-4 grid grid-cols-[84px_1fr] items-center gap-4 hover:underline">
                <img src="<?= e($guia['imagem']) ?>" alt="" class="foto-miniatura">
                <div class="space-y-1">
                  <p class="text-xs uppercase tracking-widest font-semibold text-slate-500"><?= e($guia['tema']) ?></p>
                  <h3 class="text-lg leading-tight"><?= e($guia['titulo']) ?></h3>
                </div>
              </a>
            </li>
<?php endforeach; ?>
          </ul>
        </div>
      </section>

      <section class="rounded-lg fundo-grafite-claro overflow-hidden grid lg:grid-cols-2">
        <img src="imagens/convento-sao-francisco.jpg" alt="Convento São Francisco, um dos espaços de congressos e espetáculos da cidade" class="foto-faixa">
        <div class="p-6 space-y-4 self-center">
          <p class="text-xs uppercase tracking-widest font-semibold text-slate-600">Hospedeiras e staff</p>
          <h2 class="text-4xl">Trabalhar em eventos em Coimbra</h2>
          <p class="text-slate-600">Congressos, concertos, feiras e jogos precisam de pessoas na receção, na credenciação e nas salas. Junta-te à equipa ou encontra equipa para o teu evento.</p>
          <p class="text-slate-600">Neste momento há <?= (int) $oportunidades['total'] ?> oportunidades abertas e <?= (int) $oportunidades['vagas'] ?> vagas.</p>
          <div>
            <a href="trabalhar.php" class="inline-block m-1 ml-0 rounded-full botao-escuro font-semibold px-5 py-2.5">Quero trabalhar em eventos</a>
            <a href="trabalhar.php#preciso-de-equipa" class="inline-block m-1 rounded-full border border-slate-300 font-semibold px-5 py-2.5 hover:bg-white">Preciso de equipa</a>
          </div>
        </div>
      </section>
    </div>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
