<?php
function cartao_evento($evento, $grande = false)
{
    $hoje = date('Y-m-d');
    $marca = '';
    if ($evento['data'] === $hoje) {
        $marca = 'Hoje';
    } elseif ($evento['preco'] !== null && (float) $evento['preco'] == 0) {
        $marca = 'Gratuito';
    }
    $imagem = $evento['imagem'] ?: 'imagens/coimbra-vista.jpg';
?>
<a href="evento.php?id=<?= (int) $evento['id'] ?>" class="block space-y-4">
  <div class="relative">
    <img src="<?= e($imagem) ?>" alt="<?= e($evento['titulo']) ?>" loading="lazy" class="<?= $grande ? 'foto-cartao-grande' : 'foto-cartao' ?>">
<?php if ($marca): ?>
    <span class="marca-foto text-xs uppercase tracking-wider font-semibold"><?= $marca ?></span>
<?php endif; ?>
  </div>
  <div class="cartao-data">
    <div class="text-center">
      <span class="dia block"><?= date('j', strtotime($evento['data'])) ?></span>
      <span class="block text-xs uppercase tracking-wider font-semibold text-slate-500"><?= mes_curto($evento['data']) ?></span>
    </div>
    <div class="linha-vertical"></div>
    <div class="min-w-0 space-y-1">
      <p class="text-xs uppercase tracking-widest font-semibold texto-terracota"><?= e($evento['categoria']) ?></p>
      <h3 class="<?= $grande ? 'text-3xl' : 'text-xl' ?> leading-tight"><?= e($evento['titulo']) ?></h3>
      <p class="text-sm text-slate-500"><?= e($evento['hora']) ?> · <?= e($evento['local']) ?></p>
      <p class="text-sm font-semibold"><?= formatar_preco($evento['preco'], $evento['preco_desde']) ?></p>
    </div>
  </div>
</a>
<?php
}