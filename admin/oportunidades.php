<?php
require dirname(__DIR__) . '/bd/ligacao.php';
require dirname(__DIR__) . '/inc/funcoes.php';
require __DIR__ . '/inc/so-admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'aprovar' || $acao === 'rejeitar') {
        $consulta = $bd->prepare('UPDATE oportunidades SET estado = :estado WHERE id = :id');
        $consulta->execute([':estado' => $acao === 'aprovar' ? 'aberta' : 'rejeitada', ':id' => $id]);
        mensagem_guardar($acao === 'aprovar' ? 'Oportunidade publicada.' : 'Oportunidade rejeitada.');
    } elseif ($acao === 'apagar') {
        $consulta = $bd->prepare('DELETE FROM oportunidades WHERE id = :id');
        $consulta->execute([':id' => $id]);
        mensagem_guardar('Oportunidade apagada.');
    }

    header('Location: oportunidades.php');
    exit;
}

$todas = $bd->query('SELECT * FROM oportunidades ORDER BY data, hora_inicio')->fetchAll();
$grupos = ['pendente' => [], 'aberta' => [], 'rejeitada' => []];
foreach ($todas as $oportunidade) {
    $grupos[$oportunidade['estado']][] = $oportunidade;
}
$nomes = ['pendente' => 'Por validar', 'aberta' => 'Abertas', 'rejeitada' => 'Rejeitadas'];

$mensagem = mensagem_ler();

$titulo = 'Oportunidades';
$pagina = 'oportunidades';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="text-3xl sm:text-4xl tracking-tight">Oportunidades</h1>
      <p class="text-slate-500">Valida os pedidos de equipa enviados pelos organizadores.</p>
    </div>

<?php if ($mensagem): ?>
    <p role="status" class="rounded-lg border border-green-300 bg-green-50 p-4 text-green-900"><?= e($mensagem) ?></p>
<?php endif; ?>

<?php foreach ($grupos as $estado => $oportunidades): ?>
    <section class="space-y-3">
      <h2 class="text-2xl"><?= $nomes[$estado] ?> <span class="text-base text-slate-500">(<?= count($oportunidades) ?>)</span></h2>
<?php if (!$oportunidades): ?>
      <p class="text-sm text-slate-500">Sem oportunidades nesta lista.</p>
<?php else: ?>
      <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-sm text-left">
          <thead class="border-b border-slate-200 text-xs uppercase tracking-widest text-slate-500">
            <tr>
              <th scope="col" class="px-4 py-3">Evento</th>
              <th scope="col" class="px-4 py-3">Função</th>
              <th scope="col" class="px-4 py-3">Quando</th>
              <th scope="col" class="px-4 py-3">Vagas</th>
              <th scope="col" class="px-4 py-3">Contacto</th>
              <th scope="col" class="px-4 py-3">Ações</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
<?php foreach ($oportunidades as $oportunidade): ?>
            <tr>
              <td class="px-4 py-3 font-semibold"><?= e($oportunidade['evento']) ?></td>
              <td class="px-4 py-3"><?= e($oportunidade['funcao']) ?></td>
              <td class="px-4 py-3"><?= e(data_curta($oportunidade['data'])) ?></td>
              <td class="px-4 py-3"><?= (int) $oportunidade['vagas'] ?></td>
              <td class="px-4 py-3"><?= e($oportunidade['empresa'] ?: '—') ?><span class="block text-slate-500"><?= e($oportunidade['email']) ?></span></td>
              <td class="px-4 py-3">
                <form action="oportunidades.php" method="post">
                  <input type="hidden" name="id" value="<?= (int) $oportunidade['id'] ?>">
<?php if ($estado !== 'aberta'): ?>
                  <button type="submit" name="acao" value="aprovar" class="mr-2 rounded botao-escuro font-semibold px-3 py-1 cursor-pointer">Publicar</button>
<?php endif; ?>
<?php if ($estado !== 'rejeitada'): ?>
                  <button type="submit" name="acao" value="rejeitar" class="mr-2 rounded border border-slate-400 font-semibold px-3 py-1 hover:bg-slate-100 cursor-pointer">Rejeitar</button>
<?php endif; ?>
                  <button type="submit" name="acao" value="apagar" onclick="return confirm('Apagar esta oportunidade?')" class="rounded border border-red-400 text-red-800 font-semibold px-3 py-1 hover:bg-red-50 cursor-pointer">Apagar</button>
                </form>
              </td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
<?php endif; ?>
    </section>
<?php endforeach; ?>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>