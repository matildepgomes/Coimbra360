<?php
require __DIR__ . '/config.php';
require dirname(__DIR__) . '/inc/sessao.php';
require dirname(__DIR__) . '/inc/funcoes.php';

if (!empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$email = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $palavra_passe = $_POST['palavra_passe'] ?? '';

    if (strtolower($email) === ADMIN_EMAIL && password_verify($palavra_passe, ADMIN_PASSE)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = ADMIN_EMAIL;
        header('Location: index.php');
        exit;
    }
    $erro = 'Email ou palavra-passe incorretos.';
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entrar · Gestão Coimbra 360</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500&family=Public+Sans:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="../css/output.css">
  <link rel="stylesheet" href="../css/coimbra.css">
</head>
<body class="fundo-creme texto-grafite antialiased">
  <main class="mx-auto max-w-md px-4 py-16 space-y-6">
    <a href="../index.php"><img src="../imagens/logo/coimbra-360.png" width="140" height="40" alt="Coimbra 360, página inicial" class="logo"></a>
    <div class="space-y-1">
      <h1 class="text-3xl">Área de gestão</h1>
      <p class="text-slate-500">Entra para aprovar eventos, oportunidades e ver candidaturas.</p>
    </div>

<?php if ($erro): ?>
    <p role="alert" class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-900"><?= e($erro) ?></p>
<?php endif; ?>

    <form action="entrar.php" method="post" class="rounded-lg border border-slate-200 bg-white p-6 space-y-4">
      <div class="space-y-1">
        <label for="email" class="block text-sm font-medium">Email</label>
        <input id="email" name="email" type="email" required autocomplete="username" value="<?= e($email) ?>" class="campo">
      </div>
      <div class="space-y-1">
        <label for="palavra-passe" class="block text-sm font-medium">Palavra-passe</label>
        <input id="palavra-passe" name="palavra_passe" type="password" required autocomplete="current-password" class="campo">
      </div>
      <button type="submit" class="rounded botao-escuro font-semibold px-5 py-2.5 cursor-pointer">Entrar</button>
    </form>
  </main>
</body>
</html>