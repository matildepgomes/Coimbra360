<?php
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/sessao.php';
require __DIR__ . '/inc/funcoes.php';

$hoje = date('Y-m-d');
$disponibilidades = ['semana' => 'Dias de semana', 'fds' => 'Fins de semana', 'sempre' => 'Qualquer dia'];

$candidatura = ['nome' => '', 'email' => '', 'telefone' => '', 'disponibilidade' => '', 'experiencia' => ''];
$funcoes_escolhidas = [];
$equipa = ['empresa' => '', 'evento' => '', 'data' => '', 'vagas' => '', 'funcao' => '', 'email' => ''];
$erros_candidatura = [];
$erros_equipa = [];

$oportunidade_id = (int) ($_GET['oportunidade'] ?? $_POST['oportunidade_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formulario'] ?? '') === 'candidatura') {
    foreach ($candidatura as $campo => $valor) {
        $candidatura[$campo] = trim($_POST[$campo] ?? '');
    }
    $funcoes_escolhidas = array_values(array_intersect(FUNCOES, (array) ($_POST['funcoes'] ?? [])));

    if (mb_strlen($candidatura['nome']) < 3) {
        $erros_candidatura[] = 'Indica o teu nome completo.';
    }
    if (!filter_var($candidatura['email'], FILTER_VALIDATE_EMAIL)) {
        $erros_candidatura[] = 'Indica um email válido.';
    }
    if ($candidatura['telefone'] === '') {
        $erros_candidatura[] = 'Indica o teu telefone.';
    }
    if (!isset($disponibilidades[$candidatura['disponibilidade']])) {
        $erros_candidatura[] = 'Escolhe a tua disponibilidade.';
    }
    if (mb_strlen($candidatura['experiencia']) > 400) {
        $erros_candidatura[] = 'A experiência não pode ter mais de 400 caracteres.';
    }

    if (!$erros_candidatura) {
        $consulta = $bd->prepare('SELECT id FROM oportunidades WHERE id = :id');
        $consulta->execute([':id' => $oportunidade_id]);
        $existe = $consulta->fetchColumn();

        $consulta = $bd->prepare('INSERT INTO candidaturas (oportunidade_id, nome, email, telefone, funcoes, disponibilidade, experiencia)
            VALUES (:oportunidade, :nome, :email, :telefone, :funcoes, :disponibilidade, :experiencia)');
        $consulta->execute([
            ':oportunidade' => $existe ?: null,
            ':nome' => $candidatura['nome'],
            ':email' => $candidatura['email'],
            ':telefone' => $candidatura['telefone'],
            ':funcoes' => implode(', ', $funcoes_escolhidas) ?: null,
            ':disponibilidade' => $disponibilidades[$candidatura['disponibilidade']],
            ':experiencia' => $candidatura['experiencia'] ?: null,
        ]);

        mensagem_guardar('Candidatura enviada. Contactamos-te quando houver oportunidades à tua medida.');
        header('Location: trabalhar.php#candidatura');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formulario'] ?? '') === 'equipa') {
    foreach ($equipa as $campo => $valor) {
        $equipa[$campo] = trim($_POST[$campo] ?? '');
    }

    if ($equipa['empresa'] === '') {
        $erros_equipa[] = 'Indica a empresa ou o organizador.';
    }
    if ($equipa['evento'] === '') {
        $erros_equipa[] = 'Indica o nome do evento.';
    }
    $partes = explode('-', $equipa['data']);
    if (count($partes) !== 3 || !checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0])) {
        $erros_equipa[] = 'Indica uma data válida.';
    } elseif ($equipa['data'] < $hoje) {
        $erros_equipa[] = 'A data não pode ser anterior a hoje.';
    }
    if (!ctype_digit($equipa['vagas']) || $equipa['vagas'] < 1 || $equipa['vagas'] > 50) {
        $erros_equipa[] = 'O número de pessoas tem de estar entre 1 e 50.';
    }
    if (!in_array($equipa['funcao'], FUNCOES)) {
        $erros_equipa[] = 'Escolhe a função.';
    }
    if (!filter_var($equipa['email'], FILTER_VALIDATE_EMAIL)) {
        $erros_equipa[] = 'Indica um email de contacto válido.';
    }

    if (!$erros_equipa) {
        $consulta = $bd->prepare("INSERT INTO oportunidades (evento, funcao, data, vagas, empresa, email, estado)
            VALUES (:evento, :funcao, :data, :vagas, :empresa, :email, 'pendente')");
        $consulta->execute([
            ':evento' => $equipa['evento'],
            ':funcao' => $equipa['funcao'],
            ':data' => $equipa['data'],
            ':vagas' => (int) $equipa['vagas'],
            ':empresa' => $equipa['empresa'],
            ':email' => $equipa['email'],
        ]);

        mensagem_guardar('Pedido enviado. Depois de validado, é publicado como oportunidade.');
        header('Location: trabalhar.php#preciso-de-equipa');
        exit;
    }
}

$consulta = $bd->prepare("SELECT * FROM oportunidades WHERE estado = 'aberta' AND data >= :hoje ORDER BY data, hora_inicio");
$consulta->execute([':hoje' => $hoje]);
$oportunidades = $consulta->fetchAll();
$total_vagas = array_sum(array_column($oportunidades, 'vagas'));

$escolhida = null;
foreach ($oportunidades as $oportunidade) {
    if ((int) $oportunidade['id'] === $oportunidade_id) {
        $escolhida = $oportunidade;
    }
}

$mensagem = mensagem_ler();

$titulo = 'Trabalhar em Eventos';
$pagina = 'trabalhar';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-10">
    <nav class="text-sm text-slate-500" aria-label="Caminho">
      <span><a href="index.php" class="hover:underline">Início</a> <span aria-hidden="true">/</span> <span class="text-slate-900">Trabalhar em Eventos</span></span>
    </nav>

<?php if ($mensagem): ?>
    <p role="status" class="rounded-lg border border-green-300 bg-green-50 p-4 text-green-900"><?= e($mensagem) ?></p>
<?php endif; ?>

    <section class="rounded-lg fundo-grafite-claro overflow-hidden grid lg:grid-cols-2">
      <img src="imagens/convento-sao-francisco.jpg" alt="Convento São Francisco, um dos espaços de congressos da cidade" class="foto-faixa">
      <div class="p-6 space-y-3 self-center">
        <p class="text-xs uppercase tracking-widest font-semibold text-slate-600">Hospedeiras e staff</p>
        <h1 class="text-3xl sm:text-4xl tracking-tight">Trabalhar em eventos em Coimbra</h1>
        <p class="text-slate-600">Congressos, concertos, feiras e jogos precisam de pessoas na receção, na credenciação e nas salas. Vê as oportunidades abertas, candidata-te ou pede equipa para o teu evento.</p>
        <div>
          <a href="#oportunidades" class="inline-block m-1 ml-0 rounded botao-escuro font-semibold px-4 py-2">Ver oportunidades</a>
          <a href="#preciso-de-equipa" class="inline-block m-1 rounded border border-slate-900 bg-white font-semibold px-4 py-2 hover:bg-slate-100">Preciso de equipa</a>
        </div>
      </div>
    </section>

    <section id="oportunidades" class="scroll-mt-24 space-y-6">
      <div class="cabecalho-seccao">
        <div class="space-y-1">
          <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Oportunidades</p>
          <h2 class="text-3xl">Oportunidades abertas</h2>
          <p class="text-slate-500"><?= count($oportunidades) ?> oportunidades · <?= (int) $total_vagas ?> vagas por preencher</p>
        </div>
      </div>
<?php if (!$oportunidades): ?>
      <p class="text-slate-600">Neste momento não há oportunidades abertas.</p>
<?php else: ?>
      <ul class="grid gap-6 md:grid-cols-2">
<?php foreach ($oportunidades as $oportunidade): ?>
        <li class="rounded-lg border border-slate-200 bg-white p-5 space-y-3">
          <div class="grid grid-cols-[1fr_auto] items-start gap-2">
            <div>
              <p class="text-xs uppercase tracking-widest font-semibold texto-terracota"><?= e($oportunidade['evento']) ?></p>
              <h3 class="text-xl leading-tight"><?= e($oportunidade['funcao']) ?></h3>
            </div>
            <span class="rounded-full fundo-terracota-clara texto-terracota text-xs font-semibold px-2 py-0.5"><?= (int) $oportunidade['vagas'] ?> <?= (int) $oportunidade['vagas'] === 1 ? 'vaga' : 'vagas' ?></span>
          </div>
          <dl class="grid grid-cols-2 gap-2 text-sm">
            <div><dt class="text-xs text-slate-500">Quando</dt><dd><?= e(data_curta($oportunidade['data'])) ?><?= $oportunidade['hora_inicio'] ? ' · ' . e($oportunidade['hora_inicio']) . ' às ' . e($oportunidade['hora_fim']) : '' ?></dd></div>
            <div><dt class="text-xs text-slate-500">Onde</dt><dd><?= e($oportunidade['local'] ?: 'A confirmar') ?></dd></div>
            <div><dt class="text-xs text-slate-500">Remuneração</dt><dd class="font-semibold"><?= e($oportunidade['remuneracao'] ?: 'A combinar') ?></dd></div>
          </dl>
<?php if ($oportunidade['descricao']): ?>
          <p class="text-sm text-slate-600"><?= e($oportunidade['descricao']) ?></p>
<?php endif; ?>
          <a href="trabalhar.php?oportunidade=<?= (int) $oportunidade['id'] ?>#candidatura" class="block rounded botao-escuro font-semibold px-4 py-2 text-center">Candidatar-me</a>
        </li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>
    </section>

    <div class="grid gap-8 lg:grid-cols-2 items-start">
      <section id="candidatura" class="scroll-mt-24 rounded-lg border border-slate-200 bg-white p-6 space-y-4">
        <div class="space-y-1">
          <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Quero trabalhar em eventos</p>
          <h2 class="text-3xl">Candidatura</h2>
          <p class="text-sm text-slate-500">Guardamos o teu perfil e contactamos-te quando houver oportunidades à tua medida.</p>
<?php if ($escolhida): ?>
          <p class="text-sm font-semibold">A candidatar-te a: <?= e($escolhida['funcao']) ?> · <?= e($escolhida['evento']) ?></p>
<?php endif; ?>
        </div>

<?php if ($erros_candidatura): ?>
        <div role="alert" class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-900">
          <ul class="list-disc pl-5 text-sm">
<?php foreach ($erros_candidatura as $erro): ?>
            <li><?= e($erro) ?></li>
<?php endforeach; ?>
          </ul>
        </div>
<?php endif; ?>

        <form action="trabalhar.php#candidatura" method="post" class="space-y-4">
          <input type="hidden" name="formulario" value="candidatura">
          <input type="hidden" name="oportunidade_id" value="<?= $escolhida ? (int) $escolhida['id'] : 0 ?>">
          <div class="space-y-1">
            <label for="cand-nome" class="block text-sm font-medium">Nome completo <span class="text-red-700">*</span></label>
            <input id="cand-nome" name="nome" type="text" required minlength="3" value="<?= e($candidatura['nome']) ?>" class="campo">
          </div>
          <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1">
              <label for="cand-email" class="block text-sm font-medium">Email <span class="text-red-700">*</span></label>
              <input id="cand-email" name="email" type="email" required autocomplete="email" value="<?= e($candidatura['email']) ?>" class="campo">
            </div>
            <div class="space-y-1">
              <label for="cand-telefone" class="block text-sm font-medium">Telefone <span class="text-red-700">*</span></label>
              <input id="cand-telefone" name="telefone" type="text" required value="<?= e($candidatura['telefone']) ?>" class="campo">
            </div>
          </div>
          <fieldset class="space-y-2">
            <legend class="text-sm font-medium mb-2">Funções que te interessam</legend>
            <div class="grid gap-2 grid-cols-2">
<?php foreach (FUNCOES as $funcao): ?>
              <label class="block text-sm"><input type="checkbox" name="funcoes[]" value="<?= e($funcao) ?>"<?= in_array($funcao, $funcoes_escolhidas) ? ' checked' : '' ?> class="mr-2 h-4 w-4 align-middle"><?= e($funcao) ?></label>
<?php endforeach; ?>
            </div>
          </fieldset>
          <div class="space-y-1">
            <label for="cand-disponibilidade" class="block text-sm font-medium">Disponibilidade <span class="text-red-700">*</span></label>
            <select id="cand-disponibilidade" name="disponibilidade" required class="campo">
              <option value="">Escolhe uma opção</option>
<?php foreach ($disponibilidades as $valor => $texto): ?>
              <option value="<?= $valor ?>"<?= $candidatura['disponibilidade'] === $valor ? ' selected' : '' ?>><?= $texto ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div class="space-y-1">
            <label for="cand-experiencia" class="block text-sm font-medium">Experiência <span class="text-slate-500 font-normal">(opcional)</span></label>
            <textarea id="cand-experiencia" name="experiencia" rows="3" maxlength="400" placeholder="ex.: Fiz receção em dois congressos na Universidade." class="campo"><?= e($candidatura['experiencia']) ?></textarea>
          </div>
          <button type="submit" class="rounded botao-escuro font-semibold px-5 py-2.5 cursor-pointer">Enviar candidatura</button>
        </form>
      </section>

      <section id="preciso-de-equipa" class="scroll-mt-24 rounded-lg fundo-areia p-6 space-y-4">
        <div class="space-y-1">
          <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Para organizadores</p>
          <h2 class="text-3xl">Preciso de equipa</h2>
          <p class="text-sm text-slate-500">Depois de validado, o pedido é publicado como oportunidade e começa a receber candidaturas.</p>
        </div>

<?php if ($erros_equipa): ?>
        <div role="alert" class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-900">
          <ul class="list-disc pl-5 text-sm">
<?php foreach ($erros_equipa as $erro): ?>
            <li><?= e($erro) ?></li>
<?php endforeach; ?>
          </ul>
        </div>
<?php endif; ?>

        <form action="trabalhar.php#preciso-de-equipa" method="post" class="space-y-4">
          <input type="hidden" name="formulario" value="equipa">
          <div class="space-y-1">
            <label for="eq-empresa" class="block text-sm font-medium">Empresa ou organizador <span class="text-red-700">*</span></label>
            <input id="eq-empresa" name="empresa" type="text" required value="<?= e($equipa['empresa']) ?>" class="campo">
          </div>
          <div class="space-y-1">
            <label for="eq-evento" class="block text-sm font-medium">Nome do evento <span class="text-red-700">*</span></label>
            <input id="eq-evento" name="evento" type="text" required value="<?= e($equipa['evento']) ?>" class="campo">
          </div>
          <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1">
              <label for="eq-data" class="block text-sm font-medium">Data <span class="text-red-700">*</span></label>
              <input id="eq-data" name="data" type="date" required min="<?= $hoje ?>" value="<?= e($equipa['data']) ?>" class="campo">
            </div>
            <div class="space-y-1">
              <label for="eq-vagas" class="block text-sm font-medium">Número de pessoas <span class="text-red-700">*</span></label>
              <input id="eq-vagas" name="vagas" type="number" required min="1" max="50" value="<?= e($equipa['vagas']) ?>" class="campo">
            </div>
          </div>
          <div class="space-y-1">
            <label for="eq-funcao" class="block text-sm font-medium">Função <span class="text-red-700">*</span></label>
            <select id="eq-funcao" name="funcao" required class="campo">
              <option value="">Escolhe a função</option>
<?php foreach (FUNCOES as $funcao): ?>
              <option value="<?= e($funcao) ?>"<?= $equipa['funcao'] === $funcao ? ' selected' : '' ?>><?= e($funcao) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div class="space-y-1">
            <label for="eq-email" class="block text-sm font-medium">Email de contacto <span class="text-red-700">*</span></label>
            <input id="eq-email" name="email" type="email" required autocomplete="email" value="<?= e($equipa['email']) ?>" class="campo">
          </div>
          <button type="submit" class="rounded botao-escuro font-semibold px-5 py-2.5 cursor-pointer">Enviar pedido</button>
        </form>
      </section>
    </div>
    <div class="pt-4 border-t border-slate-200">
      <a href="index.php" class="inline-block rounded-full menu-ativo font-semibold px-3 py-1">← Voltar</a>
    </div>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
