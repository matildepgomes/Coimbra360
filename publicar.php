<?php
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/sessao.php';
require __DIR__ . '/inc/funcoes.php';

$campos = ['titulo', 'categoria', 'subcategoria', 'descricao', 'data', 'hora', 'local', 'local_outro', 'preco', 'link', 'organizador', 'email', 'telefone'];
$dados = array_fill_keys($campos, '');
$gratuito = false;
$consentimento = false;
$erros = [];

$categorias = $bd->query('SELECT id, nome FROM categorias ORDER BY id')->fetchAll();
$locais = $bd->query('SELECT id, nome FROM locais ORDER BY nome')->fetchAll();
$ids_categorias = array_column($categorias, 'id');
$ids_locais = array_column($locais, 'id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($campos as $campo) {
        $dados[$campo] = trim($_POST[$campo] ?? '');
    }
    $gratuito = isset($_POST['gratuito']);
    $consentimento = isset($_POST['consentimento']);

    if (mb_strlen($dados['titulo']) < 5 || mb_strlen($dados['titulo']) > 80) {
        $erros[] = 'O nome do evento tem de ter entre 5 e 80 caracteres.';
    }
    if (!in_array((int) $dados['categoria'], $ids_categorias)) {
        $erros[] = 'Escolhe uma categoria.';
    }
    if (mb_strlen($dados['descricao']) < 30 || mb_strlen($dados['descricao']) > 600) {
        $erros[] = 'A descrição tem de ter entre 30 e 600 caracteres.';
    }

    $partes = explode('-', $dados['data']);
    if (count($partes) !== 3 || !checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0])) {
        $erros[] = 'Indica uma data válida.';
    } elseif ($dados['data'] < date('Y-m-d')) {
        $erros[] = 'A data do evento não pode ser anterior a hoje.';
    }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $dados['hora'])) {
        $erros[] = 'Indica uma hora de início válida.';
    }

    $local_id = (int) $dados['local'];
    if ($local_id > 0 && !in_array($local_id, $ids_locais)) {
        $erros[] = 'Escolhe um local da lista.';
    } elseif ($dados['local'] === '') {
        $erros[] = 'Escolhe o local.';
    } elseif ($local_id === 0 && $dados['local_outro'] === '') {
        $erros[] = 'Escreve o nome do local.';
    }

    $preco = null;
    if ($gratuito) {
        $preco = 0.0;
    } elseif ($dados['preco'] !== '') {
        if (!is_numeric($dados['preco']) || $dados['preco'] < 0 || $dados['preco'] > 500) {
            $erros[] = 'O preço tem de estar entre 0 e 500 euros.';
        } else {
            $preco = (float) $dados['preco'];
        }
    }

    if ($dados['link'] !== '' && !preg_match('#^https?://#i', $dados['link'])) {
        $erros[] = 'O link dos bilhetes tem de começar por http:// ou https://.';
    }

    if (mb_strlen($dados['organizador']) < 2) {
        $erros[] = 'Indica o nome do organizador.';
    }
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indica um email válido.';
    }
    if (!$consentimento) {
        $erros[] = 'Tens de confirmar que a informação está correta.';
    }

    $extensao = '';
    if (!empty($_FILES['imagem']['name'])) {
        $tipos = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'];
        $info = $_FILES['imagem']['error'] === UPLOAD_ERR_OK ? @getimagesize($_FILES['imagem']['tmp_name']) : false;
        if (!$info || !isset($tipos[$info[2]])) {
            $erros[] = 'A fotografia tem de ser um ficheiro JPG ou PNG.';
        } elseif ($_FILES['imagem']['size'] > 2 * 1024 * 1024) {
            $erros[] = 'A fotografia não pode ter mais de 2 MB.';
        } else {
            $extensao = $tipos[$info[2]];
        }
    }

    if (!$erros) {
        $imagem = null;
        if ($extensao !== '') {
            $imagem = 'uploads/eventos/' . uniqid('evento-') . '.' . $extensao;
            move_uploaded_file($_FILES['imagem']['tmp_name'], __DIR__ . '/' . $imagem);
        }

        $consulta = $bd->prepare("INSERT INTO eventos (titulo, categoria_id, subcategoria, descricao, data, hora, local_id, local_outro, preco, imagem, link_bilhetes, organizador, email, telefone, estado)
            VALUES (:titulo, :categoria, :subcategoria, :descricao, :data, :hora, :local_id, :local_outro, :preco, :imagem, :link, :organizador, :email, :telefone, 'pendente')");
        $consulta->execute([
            ':titulo' => $dados['titulo'],
            ':categoria' => (int) $dados['categoria'],
            ':subcategoria' => $dados['subcategoria'] ?: null,
            ':descricao' => $dados['descricao'],
            ':data' => $dados['data'],
            ':hora' => $dados['hora'],
            ':local_id' => $local_id > 0 ? $local_id : null,
            ':local_outro' => $local_id > 0 ? null : $dados['local_outro'],
            ':preco' => $preco,
            ':imagem' => $imagem,
            ':link' => $dados['link'] ?: null,
            ':organizador' => $dados['organizador'],
            ':email' => $dados['email'],
            ':telefone' => $dados['telefone'] ?: null,
        ]);

        mensagem_guardar('Recebemos o teu evento. Depois de validado pela equipa, aparece na agenda.');
        header('Location: publicar.php');
        exit;
    }
}

$mensagem = mensagem_ler();

$titulo = 'Publicar evento';
$pagina = 'publicar';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">
    <nav class="text-sm text-slate-500" aria-label="Caminho">
      <span><a href="index.php" class="hover:underline">Início</a> <span aria-hidden="true">/</span> <span class="text-slate-900">Publicar evento</span></span>
    </nav>

    <div class="space-y-1">
      <p class="text-xs uppercase tracking-widest font-semibold texto-terracota">Para organizadores</p>
      <h1 class="text-3xl sm:text-4xl tracking-tight">Publicar um evento</h1>
      <p class="text-slate-500">Preenche os dados do evento. Antes de aparecer na agenda, a equipa do Coimbra 360 valida a informação.</p>
    </div>

<?php if ($mensagem): ?>
    <p role="status" class="rounded-lg border border-green-300 bg-green-50 p-4 text-green-900"><?= e($mensagem) ?></p>
<?php endif; ?>

<?php if ($erros): ?>
    <div role="alert" class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-900">
      <p class="font-semibold">Corrige os seguintes pontos:</p>
      <ul class="list-disc pl-5 text-sm">
<?php foreach ($erros as $erro): ?>
        <li><?= e($erro) ?></li>
<?php endforeach; ?>
      </ul>
    </div>
<?php endif; ?>

    <div class="grid gap-8 lg:grid-cols-[1fr_20rem] items-start">
      <form action="publicar.php" method="post" enctype="multipart/form-data" class="min-w-0 rounded-lg border border-slate-200 bg-white p-6 space-y-8">

        <fieldset class="space-y-4">
          <legend class="text-2xl mb-2">1. O evento</legend>
          <div class="space-y-1">
            <label for="titulo" class="block text-sm font-medium">Nome do evento <span class="text-red-700">*</span></label>
            <input id="titulo" name="titulo" type="text" required minlength="5" maxlength="80" value="<?= e($dados['titulo']) ?>" placeholder="ex.: Concerto de Outono" class="campo">
          </div>
          <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1">
              <label for="categoria" class="block text-sm font-medium">Categoria <span class="text-red-700">*</span></label>
              <select id="categoria" name="categoria" required class="campo">
                <option value="">Escolhe a categoria</option>
<?php foreach ($categorias as $categoria): ?>
                <option value="<?= (int) $categoria['id'] ?>"<?= (int) $dados['categoria'] === (int) $categoria['id'] ? ' selected' : '' ?>><?= e($categoria['nome']) ?></option>
<?php endforeach; ?>
              </select>
            </div>
            <div class="space-y-1">
              <label for="subcategoria" class="block text-sm font-medium">Subcategoria <span class="text-slate-500 font-normal">(opcional)</span></label>
              <input id="subcategoria" name="subcategoria" type="text" value="<?= e($dados['subcategoria']) ?>" placeholder="ex.: Fado de Coimbra" class="campo">
            </div>
          </div>
          <div class="space-y-1">
            <label for="descricao" class="block text-sm font-medium">Descrição <span class="text-red-700">*</span></label>
            <textarea id="descricao" name="descricao" rows="4" required minlength="30" maxlength="600" placeholder="O que vai acontecer, para quem é, quanto tempo dura…" class="campo"><?= e($dados['descricao']) ?></textarea>
            <p class="text-xs text-slate-500">Entre 30 e 600 caracteres.</p>
          </div>
        </fieldset>

        <fieldset class="space-y-4">
          <legend class="text-2xl mb-2">2. Quando e onde</legend>
          <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1">
              <label for="data" class="block text-sm font-medium">Data <span class="text-red-700">*</span></label>
              <input id="data" name="data" type="date" required min="<?= date('Y-m-d') ?>" value="<?= e($dados['data']) ?>" class="campo">
            </div>
            <div class="space-y-1">
              <label for="hora" class="block text-sm font-medium">Hora de início <span class="text-red-700">*</span></label>
              <input id="hora" name="hora" type="time" required value="<?= e($dados['hora']) ?>" class="campo">
            </div>
          </div>
          <div class="space-y-1">
            <label for="local" class="block text-sm font-medium">Local <span class="text-red-700">*</span></label>
            <select id="local" name="local" required class="campo">
              <option value="">Escolhe o local</option>
<?php foreach ($locais as $local): ?>
              <option value="<?= (int) $local['id'] ?>"<?= $dados['local'] === (string) $local['id'] ? ' selected' : '' ?>><?= e($local['nome']) ?></option>
<?php endforeach; ?>
              <option value="0"<?= $dados['local'] === '0' ? ' selected' : '' ?>>Outro local</option>
            </select>
          </div>
          <div class="space-y-1">
            <label for="local-outro" class="block text-sm font-medium">Se escolheste “Outro local”, escreve qual <span class="text-slate-500 font-normal">(opcional)</span></label>
            <input id="local-outro" name="local_outro" type="text" value="<?= e($dados['local_outro']) ?>" placeholder="Nome e morada do local" class="campo">
          </div>
        </fieldset>

        <fieldset class="space-y-4">
          <legend class="text-2xl mb-2">3. Bilhetes e imagem</legend>
          <div class="grid gap-4 sm:grid-cols-2 items-end">
            <div class="space-y-1">
              <label for="preco" class="block text-sm font-medium">Preço (€) <span class="text-slate-500 font-normal">(opcional)</span></label>
              <input id="preco" name="preco" type="number" min="0" max="500" step="0.5" value="<?= e($dados['preco']) ?>" placeholder="ex.: 12" class="campo">
            </div>
            <label class="block text-sm py-2"><input id="gratuito" name="gratuito" type="checkbox"<?= $gratuito ? ' checked' : '' ?> class="mr-2 h-4 w-4 align-middle">Evento gratuito</label>
          </div>
          <div class="space-y-1">
            <label for="link" class="block text-sm font-medium">Link oficial dos bilhetes <span class="text-slate-500 font-normal">(opcional)</span></label>
            <input id="link" name="link" type="text" value="<?= e($dados['link']) ?>" placeholder="https://" class="campo">
            <p class="text-xs text-slate-500">O Coimbra 360 não vende bilhetes: este link leva ao site oficial do organizador.</p>
          </div>
          <div class="space-y-1">
            <label for="imagem" class="block text-sm font-medium">Fotografia do evento <span class="text-slate-500 font-normal">(opcional, JPG ou PNG, até 2 MB)</span></label>
            <input id="imagem" name="imagem" type="file" accept="image/jpeg,image/png" class="text-sm text-slate-600">
          </div>
        </fieldset>

        <fieldset class="space-y-4">
          <legend class="text-2xl mb-2">4. Organizador</legend>
          <div class="space-y-1">
            <label for="organizador" class="block text-sm font-medium">Nome do organizador <span class="text-red-700">*</span></label>
            <input id="organizador" name="organizador" type="text" required minlength="2" value="<?= e($dados['organizador']) ?>" class="campo">
          </div>
          <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1">
              <label for="email" class="block text-sm font-medium">Email <span class="text-red-700">*</span></label>
              <input id="email" name="email" type="email" required autocomplete="email" value="<?= e($dados['email']) ?>" placeholder="nome@exemplo.pt" class="campo">
            </div>
            <div class="space-y-1">
              <label for="telefone" class="block text-sm font-medium">Telefone <span class="text-slate-500 font-normal">(opcional)</span></label>
              <input id="telefone" name="telefone" type="text" value="<?= e($dados['telefone']) ?>" placeholder="ex.: 912 345 678" class="campo">
            </div>
          </div>
          <label class="block text-sm"><input id="consentimento" name="consentimento" type="checkbox" required<?= $consentimento ? ' checked' : '' ?> class="mr-2 h-4 w-4 align-middle">Confirmo que a informação está correta e aceito que o evento seja validado antes de ser publicado. <span class="text-red-700">*</span></label>
        </fieldset>

        <div class="pt-2 border-t border-slate-200 grid gap-3 sm:grid-cols-[auto_auto_1fr] items-center">
          <button type="submit" class="rounded botao-escuro font-semibold px-5 py-2.5 cursor-pointer">Enviar para aprovação</button>
          <a href="index.php" class="text-sm text-slate-600 hover:underline">Cancelar</a>
          <p class="text-xs text-slate-500 sm:text-right"><span class="text-red-700">*</span> campo obrigatório</p>
        </div>
      </form>

      <aside class="lg:sticky lg:top-24 rounded-lg fundo-areia p-6 space-y-4">
        <h2 class="text-2xl">Como funciona</h2>
        <ul class="space-y-3 text-sm text-slate-600">
          <li><span class="font-semibold texto-grafite">1. Envias o evento.</span> Fica com o estado “pendente de aprovação”.</li>
          <li><span class="font-semibold texto-grafite">2. A equipa valida.</span> Confirmamos a data, o local e o link dos bilhetes.</li>
          <li><span class="font-semibold texto-grafite">3. O evento é publicado.</span> Aparece na agenda e na página da sua categoria.</li>
        </ul>
        <p class="text-xs text-slate-500">A publicação é gratuita. Se precisares de staff para o evento, faz o pedido em <a href="trabalhar.php#preciso-de-equipa" class="font-semibold hover:underline">Trabalhar em Eventos</a>.</p>
      </aside>
    </div>
    <div class="pt-4 border-t border-slate-200">
      <a href="index.php" class="inline-block rounded-full menu-ativo font-semibold px-3 py-1">← Voltar</a>
    </div>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
