<?php
require dirname(__DIR__) . '/bd/ligacao.php';
require dirname(__DIR__) . '/inc/funcoes.php';
require __DIR__ . '/inc/so-admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'aprovar' || $acao === 'rejeitar') {
        $consulta = $bd->prepare('UPDATE eventos SET estado = :estado WHERE id = :id');
        $consulta->execute([':estado' => $acao === 'aprovar' ? 'aprovado' : 'rejeitado', ':id' => $id]);
        mensagem_guardar($acao === 'aprovar' ? 'Evento aprovado.' : 'Evento rejeitado.');
    } elseif ($acao === 'apagar') {
        $consulta = $bd->prepare('SELECT imagem FROM eventos WHERE id = :id');
        $consulta->execute([':id' => $id]);
        $imagem = $consulta->fetchColumn();

        $consulta = $bd->prepare('DELETE FROM eventos WHERE id = :id');
        $consulta->execute([':id' => $id]);

        if ($imagem && str_starts_with($imagem, 'uploads/') && file_exists(dirname(__DIR__) . '/' . $imagem)) {
            unlink(dirname(__DIR__) . '/' . $imagem);
        }
        mensagem_guardar('Evento apagado.');
    }

    header('Location: eventos.php');
    exit;
}

$todos = $bd->query('SELECT e.*, c.nome AS categoria FROM eventos e JOIN categorias c ON c.id = e.categoria_id ORDER BY e.data, e.hora')->fetchAll();
$grupos = ['pendente' => [], 'aprovado' => [], 'rejeitado' => []];
foreach ($todos as $evento) {
    $grupos[$evento['estado']][] = $evento;
}
$nomes = ['pendente' => 'Por validar', 'aprovado' => 'Publicados', 'rejeitado' => 'Rejeitados'];

$mensagem = mensagem_ler();

$titulo = 'Eventos';
$pagina = 'eventos';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="text-3xl sm:text-4xl tracking-tight">Eventos</h1>
      <p class="text-slate-500">Aprova ou rejeita os eventos enviados pelos organizadores.</p>
    </div>

<?php if ($mensagem): ?>
    <p role="status" class="rounded-lg border border-green-300 bg-green-50 p-4 text-green-900"><?= e($mensagem) ?></p>
<?php endif; ?>

<?php foreach ($grupos as $estado => $eventos): ?>
    <section class="space-y-3">
      <h2 class="text-2xl"><?= $nomes[$estado] ?> <span class="text-base text-slate-500">(<?= count($eventos) ?>)</span></h2>
<?php if (!$eventos): ?>
      <p class="text-sm text-slate-500">Sem eventos nesta lista.</p>
<?php else: ?>
      <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-sm text-left">
          <thead class="border-b border-slate-200 text-xs uppercase tracking-widest text-slate-500">
            <tr>
              <th scope="col" class="px-4 py-3">Evento</th>
              <th scope="col" class="px-4 py-3">Quando</th>
              <th scope="col" class="px-4 py-3">Organizador</th>
              <th scope="col" class="px-4 py-3">Ações</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
<?php foreach ($eventos as $evento): ?>
            <tr>
              <td class="px-4 py-3">
                <?php if ($estado === 'aprovado'): ?><a href="../evento.php?id=<?= (int) $evento['id'] ?>" class="font-semibold hover:underline"><?= e($evento['titulo']) ?></a><?php else: ?><span class="font-semibold"><?= e($evento['titulo']) ?></span><?php endif; ?>
                <span class="block text-slate-500"><?= e($evento['categoria']) ?></span>
              </td>
              <td class="px-4 py-3"><?= e(data_curta($evento['data'])) ?> · <?= e($evento['hora']) ?></td>
              <td class="px-4 py-3"><?= e($evento['organizador']) ?><span class="block text-slate-500"><?= e($evento['email']) ?></span></td>
              <td class="px-4 py-3">
                <form action="eventos.php" method="post">
                  <input type="hidden" name="id" value="<?= (int) $evento['id'] ?>">
<?php if ($estado !== 'aprovado'): ?>
                  <button type="submit" name="acao" value="aprovar" class="mr-2 rounded botao-escuro font-semibold px-3 py-1 cursor-pointer">Aprovar</button>
<?php endif; ?>
<?php if ($estado !== 'rejeitado'): ?>
                  <button type="submit" name="acao" value="rejeitar" class="mr-2 rounded border border-slate-400 font-semibold px-3 py-1 hover:bg-slate-100 cursor-pointer">Rejeitar</button>
<?php endif; ?>
                  <button type="submit" name="acao" value="apagar" onclick="return confirm('Apagar este evento?')" class="rounded border border-red-400 text-red-800 font-semibold px-3 py-1 hover:bg-red-50 cursor-pointer">Apagar</button>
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
