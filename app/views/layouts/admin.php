<?php
$u = Auth::user();
$perfil = Auth::perfil();
$ctrl = explode('/', get('r', 'dashboard/index'))[0];
$menu = [
    'Visão geral' => [['dashboard', 'Painel', 'home', 'dashboard/index', '']],
    'Departamento de Seleção' => [
        ['concurso', 'Concursos e cargos', 'file', 'concurso/index', 'UC02'],
        ['prova', 'Provas e desempate', 'clip', 'prova/index', 'UC03'],
        ['candidato', 'Candidatos', 'users', 'candidato/index', 'UC04'],
        ['local', 'Locais de prova', 'map', 'local/index', 'UC05'],
    ],
    'Departamento de Resultados' => [
        ['aplicacao', 'Ausências e gabaritos', 'check', 'aplicacao/index', 'UC06'],
        ['recurso', 'Recursos', 'flag', 'recurso/index', 'UC08'],
    ],
    'Supervisor de Seleção' => [
        ['correcao', 'Gabarito e correção', 'trophy', 'correcao/index', 'UC07'],
        ['financeiro', 'Relatório financeiro', 'dollar', 'financeiro/index', 'UC11'],
    ],
    'Qualidade' => [['teste', 'Casos de teste', 'flask', 'teste/index', '56 CTs']],
];
$presets = [['real', 'Hoje (data real)'], ['2026-01-20', '20/01/2026 · inscrições abertas'], ['2026-02-16', '16/02/2026 · último dia p/ cadastrar candidato'],
            ['2026-02-17', '17/02/2026 · prazo encerrado'], ['2026-02-18', '18/02/2026 · documentos liberados'], ['2026-03-22', '22/03/2026 · dia da última prova'],
            ['2026-03-23', '23/03/2026 · gabarito liberado']];
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?> · SGCP — AAG Seleções</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23f4b223'/%3E%3Ctext x='16' y='21' font-size='12' font-weight='700' text-anchor='middle' fill='%232a1d00' font-family='Arial'%3EAAG%3C/text%3E%3C/svg%3E">
</head>
<body class="app">
<aside class="sidebar" id="sidebar">
  <button type="button" class="icon-btn only-mobile side-close" data-close-menu aria-label="Fechar menu"><?= icone('x', 20) ?></button>
  <a class="brand" href="<?= url('dashboard/index') ?>">
    <span class="brand-mark">AAG</span>
    <span><strong>SGCP</strong><small>Gestão de Concursos Públicos</small></span>
  </a>
  <nav>
    <?php foreach ($menu as $grupo => $itens): ?>
      <div class="nav-group"><?= e($grupo) ?></div>
      <?php foreach ($itens as [$c, $nome, $ic, $rota, $uc]): ?>
        <a class="nav-link <?= $ctrl === $c ? 'active' : '' ?>" href="<?= url($rota) ?>">
          <?= icone($ic) ?><span><?= e($nome) ?></span><?php if ($uc): ?><em><?= e($uc) ?></em><?php endif; ?>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
    <div class="nav-group">Candidatos</div>
    <a class="nav-link" href="<?= url('site/index') ?>" target="_blank"><?= icone('globe') ?><span>Site do candidato</span><em>UC09/10</em></a>
  </nav>
  <div class="side-foot">
    <div class="db-badge <?= Db::driver() ?>" title="<?= e(Db::aviso()) ?>">
      <?= icone('db', 16) ?>
      <span><?= Db::driver() === 'mysql' ? 'MySQL conectado' : 'Modo demonstração (arquivos JSON)' ?></span>
    </div>
    <div class="mode-badge"><?= Config::rigido() ? 'Regras rígidas: ligadas' : 'Modo livre: regras viram avisos' ?></div>
  </div>
</aside>
<div class="shade" data-close-menu></div>

<div class="main">
  <header class="topbar">
    <button class="icon-btn only-mobile" data-open-menu aria-label="Abrir menu"><?= icone('menu', 22) ?></button>
    <h1 class="top-title"><?= e($titulo) ?></h1>
    <div class="top-tools">
      <details class="pop">
        <summary class="chip" title="Data do sistema (simula os prazos dos testes)"><?= icone('calendar', 16) ?><span><?= dmy(hoje()) ?><?= isset($_SESSION['data_sistema']) ? ' · simulada' : '' ?></span></summary>
        <form method="post" action="<?= url('sistema/data') ?>" class="pop-box">
          <strong>Data do sistema</strong>
          <p class="muted small">Os prazos (5, 7 e 1 dia) usam esta data. Escolha um cenário de teste:</p>
          <div class="preset-list">
            <?php foreach ($presets as [$val, $rot]): ?><button class="preset" name="preset" value="<?= e($val) ?>"><?= e($rot) ?></button><?php endforeach; ?>
          </div>
          <div class="row-inline"><input type="date" name="data" value="<?= e(hoje()) ?>"><button class="btn btn-sm">Aplicar</button></div>
        </form>
      </details>
      <form method="post" action="<?= url('auth/perfil') ?>" class="perfil-form">
        <label class="sr-only" for="perfil-sel">Perfil</label>
        <select id="perfil-sel" name="perfil" data-autosubmit>
          <?php foreach (['selecao' => 'Seleção', 'resultados' => 'Resultados', 'supervisor' => 'Supervisor'] as $p => $rot): ?><option value="<?= $p ?>" title="<?= e(perfilNome($p)) ?>" <?= sel($perfil, $p) ?>><?= e($rot) ?></option><?php endforeach; ?>
        </select>
      </form>
      <a class="icon-btn" href="<?= url('auth/sair') ?>" title="Sair (<?= e($u['login'] ?? '') ?>)"><?= icone('logout', 20) ?></a>
    </div>
  </header>

  <?php if ($avisoPerfil): ?>
    <div class="banner banner-warning"><?= icone('shield', 18) ?><span><strong><?= e($avisoPerfil) ?></strong> Você está como <?= e(perfilNome($perfil)) ?>; no modo livre o acesso continua liberado.</span></div>
  <?php endif; ?>

  <?php $flashes = Flash::pull(); if ($flashes): ?>
    <div class="flashes">
      <?php foreach ($flashes as [$tipo, $msg]): ?>
        <div class="flash flash-<?= e($tipo) ?>" role="status"><?= icone($tipo === 'success' ? 'check' : ($tipo === 'info' ? 'info' : 'alert'), 18) ?><span><?= e($msg) ?></span><button type="button" data-close-flash aria-label="Fechar">×</button></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <main class="content"><?= $content ?></main>
  <footer class="foot">SGCP · Estudo de caso AAG Seleções · Grupo G-02 — Teste e Qualidade de Software (CEUB)
    <form method="post" action="<?= url('sistema/resetar') ?>" data-confirm="Restaurar a massa de dados de referência? Tudo o que foi cadastrado será apagado."><button class="link-btn"><?= icone('refresh', 14) ?> Restaurar massa de dados</button></form>
  </footer>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
