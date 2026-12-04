<div class="page-head"><div><h2>Casos de teste</h2><p class="muted">Acompanhamento da execução dos 56 casos de teste (Artefatos 05 e 06)</p></div></div>

<section class="card" id="resumo-ct">
  <div class="ct-summary">
    <div><b id="n-total"><?= $resumo['total'] ?></b><small>casos</small></div>
    <div class="ok"><b id="n-passou"><?= $resumo['passou'] ?></b><small>passou</small></div>
    <div class="bad"><b id="n-falhou"><?= $resumo['falhou'] ?></b><small>falhou</small></div>
    <div><b id="n-pendente"><?= $resumo['pendente'] ?></b><small>não executados</small></div>
  </div>
  <?php $t = max(1, $resumo['total']); ?>
  <div class="stack-bar" id="stack-bar" data-total="<?= $resumo['total'] ?>">
    <i class="s-ok" style="width:<?= $resumo['passou'] / $t * 100 ?>%"></i><i class="s-bad" style="width:<?= $resumo['falhou'] / $t * 100 ?>%"></i>
  </div>
  <div class="tabs">
    <a class="tab <?= $uc === '' ? 'active' : '' ?>" href="<?= url('teste/index') ?>">Todos</a>
    <?php foreach ($por as $k => $x): ?><a class="tab <?= $uc === $k ? 'active' : '' ?>" href="<?= url('teste/index', ['uc' => $k]) ?>"><?= e($k) ?> <small><?= $x['passou'] ?>/<?= $x['total'] ?></small></a><?php endforeach; ?>
  </div>
</section>

<div class="card table-wrap">
  <table class="table">
    <thead><tr><th>ID</th><th>Caso de teste</th><th>UC</th><th>Status</th><th>Observação</th></tr></thead>
    <tbody>
    <?php foreach ($lista as $c): ?>
      <tr data-id="<?= $c['id'] ?>">
        <td><b><?= e($c['codigo']) ?></b></td><td><?= e($c['titulo']) ?></td><td><?= e($c['uc']) ?></td>
        <td><select class="ct-status st-<?= e($c['status']) ?>">
          <option value="pendente" <?= sel($c['status'], 'pendente') ?>>Não executado</option><option value="passou" <?= sel($c['status'], 'passou') ?>>Passou</option><option value="falhou" <?= sel($c['status'], 'falhou') ?>>Falhou</option>
        </select></td>
        <td><input class="ct-obs" value="<?= e($c['obs']) ?>" placeholder="Resultado obtido / defeito"></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<p class="muted small">O status é salvo automaticamente ao alterar. Use a data do sistema (topo) para executar os casos de prazo (CT04.2, CT04.3, CT09.1 a CT09.6).</p>
