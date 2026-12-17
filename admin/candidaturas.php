<?php
require dirname(__DIR__) . '/bd/ligacao.php';
require dirname(__DIR__) . '/inc/funcoes.php';
require __DIR__ . '/inc/so-admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'apagar') {
    $consulta = $bd->prepare('DELETE FROM candidaturas WHERE id = :id');
    $consulta->execute([':id' => (int) ($_POST['id'] ?? 0)]);
    mensagem_guardar('Candidatura apagada.');
    header('Location: candidaturas.php');
    exit;
}

$candidaturas = $bd->query("SELECT c.*, o.evento, o.funcao AS funcao_oportunidade
    FROM candidaturas c
    LEFT JOIN oportunidades o ON o.id = c.oportunidade_id
    ORDER BY c.criado_em DESC, c.id DESC")->fetchAll();

$mensagem = mensagem_ler();

$titulo = 'Candidaturas';
$pagina = 'candidaturas';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="text-3xl sm:text-4xl tracking-tight">Candidaturas</h1>
      <p class="text-slate-500"><?= count($candidaturas) ?> candidaturas recebidas.</p>
    </div>

<?php if ($mensagem): ?>
    <p role="status" class="rounded-lg border border-green-300 bg-green-50 p-4 text-green-900"><?= e($mensagem) ?></p>
<?php endif; ?>

<?php if (!$candidaturas): ?>
    <p class="text-sm text-slate-500">Ainda não há candidaturas.</p>
<?php else: ?>
    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
      <table class="w-full text-sm text-left">
        <thead class="border-b border-slate-200 text-xs uppercase tracking-widest text-slate-500">
          <tr>
            <th scope="col" class="px-4 py-3">Candidato</th>
            <th scope="col" class="px-4 py-3">Contacto</th>
            <th scope="col" class="px-4 py-3">Oportunidade</th>
            <th scope="col" class="px-4 py-3">Funções e disponibilidade</th>
            <th scope="col" class="px-4 py-3">Ações</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
<?php foreach ($candidaturas as $candidatura): ?>
          <tr>
            <td class="px-4 py-3 font-semibold"><?= e($candidatura['nome']) ?><span class="block font-normal text-slate-500"><?= e($candidatura['criado_em']) ?></span></td>
            <td class="px-4 py-3"><?= e($candidatura['email']) ?><span class="block text-slate-500"><?= e($candidatura['telefone']) ?></span></td>
            <td class="px-4 py-3"><?= $candidatura['evento'] ? e($candidatura['funcao_oportunidade']) . ' · ' . e($candidatura['evento']) : 'Candidatura geral' ?></td>
            <td class="px-4 py-3"><?= e($candidatura['funcoes'] ?: 'Sem preferência') ?><span class="block text-slate-500"><?= e($candidatura['disponibilidade']) ?></span><?php if ($candidatura['experiencia']): ?><span class="block text-slate-600"><?= e($candidatura['experiencia']) ?></span><?php endif; ?></td>
            <td class="px-4 py-3">
              <form action="candidaturas.php" method="post">
                <input type="hidden" name="id" value="<?= (int) $candidatura['id'] ?>">
                <button type="submit" name="acao" value="apagar" onclick="return confirm('Apagar esta candidatura?')" class="rounded border border-red-400 text-red-800 font-semibold px-3 py-1 hover:bg-red-50 cursor-pointer">Apagar</button>
              </form>
            </td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
<?php endif; ?>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
