<nav class="crumbs"><a href="<?= url('site/index') ?>">Concursos</a> / <span>Edital <?= e($c['edital']) ?></span></nav>
<section class="site-hero small">
  <span class="eyebrow">Edital nº <?= e($c['edital']) ?> · publicado em <?= dmy($c['data_publicacao']) ?></span>
  <h1><?= e($c['empresa']) ?></h1>
  <p>Inscrições de <strong><?= dmy($c['inscricao_inicio']) ?></strong> a <strong><?= dmy($c['inscricao_fim']) ?></strong> · taxa de <strong><?= money($c['taxa']) ?></strong></p>
</section>

<h2 class="section-title">Documentos e resultados</h2>
<div class="doc-grid">
  <?php foreach ($docs as [$rota, $nome, $desc, $data, $ic]):
    $lib = $data ? hoje() >= $data : true; ?>
    <a class="doc-card" href="<?= url('site/' . $rota, ['id' => $c['id']]) ?>">
      <span class="doc-ic"><?= icone(['map' => 'map', 'users' => 'users', 'card' => 'card', 'check' => 'check', 'list' => 'list', 'trophy' => 'trophy'][$ic], 22) ?></span>
      <h3><?= e($nome) ?></h3><p class="muted"><?= e($desc) ?></p>
      <?php if ($data): ?><span class="badge <?= $lib ? 'badge-ok' : 'badge-warn' ?>"><?= $lib ? 'Disponível' : 'A partir de ' . dmy($data) ?></span><?php else: ?><span class="badge badge-info">Após a correção</span><?php endif; ?>
    </a>
  <?php endforeach; ?>
</div>

<h2 class="section-title">Cargos e vagas</h2>
<div class="card table-wrap"><table class="table">
  <thead><tr><th>Cargo</th><th>Localidade</th><th class="num">Vagas</th><th class="num">Vagas PcD</th></tr></thead>
  <tbody>
  <?php foreach ($cargos as $cg) foreach (Localidade::doCargo($cg['id']) as $l): ?>
    <tr><td><?= e($cg['nome']) ?></td><td><?= e(Localidade::rotulo($l)) ?></td><td class="num"><?= (int)$l['vagas'] ?></td><td class="num"><?= (int)$l['vagas_pcd'] ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
