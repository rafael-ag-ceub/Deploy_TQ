<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?> · AAG Seleções</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23f4b223'/%3E%3Ctext x='16' y='21' font-size='12' font-weight='700' text-anchor='middle' fill='%232a1d00' font-family='Arial'%3EAAG%3C/text%3E%3C/svg%3E">
</head>
<body class="site">
<header class="site-head">
  <div class="wrap">
    <a class="site-brand" href="<?= url('site/index') ?>"><span class="brand-mark">AAG</span><span><strong>AAG Seleções</strong><small>Portal do Candidato</small></span></a>
    <nav class="site-nav">
      <a href="<?= url('site/index') ?>">Concursos</a>
      <a href="<?= url('auth/login') ?>" class="muted-link"><?= icone('shield', 15) ?> Área administrativa</a>
    </nav>
  </div>
</header>
<?php $flashes = Flash::pull(); if ($flashes): ?>
  <div class="wrap"><?php foreach ($flashes as [$tipo, $msg]): ?><div class="flash flash-<?= e($tipo) ?>"><span><?= e($msg) ?></span><button type="button" data-close-flash>×</button></div><?php endforeach; ?></div>
<?php endif; ?>
<main class="wrap site-main"><?= $content ?></main>
<footer class="site-foot"><div class="wrap">© AAG Seleções · Data de referência do portal: <?= dmy(hoje()) ?><?= isset($_SESSION['data_sistema']) ? ' (simulada)' : '' ?></div></footer>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
