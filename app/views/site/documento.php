<nav class="crumbs"><a href="<?= url('site/index') ?>">Concursos</a> / <a href="<?= url('site/concurso', ['id' => $c['id']]) ?>">Edital <?= e($c['edital']) ?></a> / <span><?= e($titulo) ?></span></nav>
<div class="page-head"><div><h1 class="doc-title"><?= e($titulo) ?></h1><p class="muted"><?= e($c['empresa']) ?> · Edital nº <?= e($c['edital']) ?></p></div>
  <?php if ($tipo !== 'cartao' || !empty($cand)): ?><button class="btn btn-soft no-print" data-print><?= icone('printer', 16) ?> Imprimir</button><?php endif; ?></div>

<?php if (!empty($aviso)): ?><div class="banner banner-warning no-print"><?= icone('info', 18) ?><span><?= e($aviso) ?></span></div><?php endif; ?>
<?php if (!empty($msg) && $tipo !== 'cartao'): ?>
  <div class="card empty"><?= icone('alert', 28) ?><h3><?= e($msg) ?></h3></div>
<?php else: ?>

<?php if ($tipo === 'lista'): foreach ($grupos as $g): ?>
  <section class="card"><h3>Prova <?= e($g['prova']['codigo']) ?> — <?= e($g['prova']['area']) ?> <small class="muted"><?= dmy($g['prova']['data_prova']) ?></small></h3>
    <?php foreach ($g['locais'] as $l): ?>
      <div class="local-block">
        <div class="local-head"><b><?= e($l['local_nome']) ?></b> · sala <?= e($l['sala']) ?><br><small class="muted"><?= e($l['endereco']) ?> · <?= dmyhm($l['horario']) ?></small></div>
        <div class="chip-row"><?php foreach ($l['cands'] as $x): ?><span class="chip"><?= e($x['nome']) ?> <small><?= e($x['inscricao']) ?></small></span><?php endforeach; if (!$l['cands']) echo '<span class="muted small">Nenhum candidato alocado.</span>'; ?></div>
      </div>
    <?php endforeach; ?>
  </section>
<?php endforeach; endif; ?>

<?php if ($tipo === 'vagas'): ?>
  <div class="card table-wrap"><table class="table">
    <thead><tr><th>Cargo</th><th>Localidade</th><th class="num">Vagas</th><th class="num">Inscritos</th><th class="num">PcD inscritos</th><th>Candidatos por vaga</th></tr></thead>
    <tbody>
    <?php foreach ($linhas as $l): ?>
      <tr><td><?= e($l['cargo']) ?></td><td><?= e(Localidade::rotulo($l['loc'])) ?></td><td class="num"><?= (int)$l['loc']['vagas'] ?></td><td class="num"><?= $l['inscritos'] ?></td><td class="num"><?= $l['pcd'] ?></td>
        <td><b><?= num($l['relacao'], 2) ?></b></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>

<?php if ($tipo === 'cartao'): ?>
  <form method="get" action="<?= BASE_URL ?>/index.php" class="card stack no-print" style="max-width:520px">
    <input type="hidden" name="r" value="site/cartao"><input type="hidden" name="id" value="<?= $c['id'] ?>">
    <label>CPF<input name="cpf" data-mask="cpf" value="<?= e($cpf) ?>" placeholder="000.000.000-00"></label>
    <label>Nº de inscrição<input name="insc" value="<?= e($insc) ?>" placeholder="2026000001"></label>
    <button class="btn">Consultar cartão</button>
  </form>
  <?php if (!empty($msg)): ?><div class="card empty"><?= icone('alert', 28) ?><h3><?= e($msg) ?></h3></div><?php endif; ?>
  <?php if (!empty($cand)): ?>
    <article class="cartao">
      <header><span class="brand-mark">AAG</span><div><small>CARTÃO DE CONFIRMAÇÃO DE INSCRIÇÃO</small><strong>Edital nº <?= e($c['edital']) ?> — <?= e($c['empresa']) ?></strong></div><div class="insc"><small>Inscrição</small><b><?= e($cand['inscricao']) ?></b></div></header>
      <div class="cartao-body">
        <dl>
          <div><dt>Candidato</dt><dd><?= e($cand['nome']) ?></dd></div>
          <div><dt>CPF</dt><dd><?= e($cand['cpf']) ?></dd></div>
          <div><dt>Nascimento</dt><dd><?= dmy($cand['nascimento']) ?></dd></div>
          <div><dt>Cargo</dt><dd><?= e($cargo['nome'] ?? '—') ?></dd></div>
          <div><dt>Localidade</dt><dd><?= e(Localidade::rotulo($loc)) ?></dd></div>
          <?php if ($cand['pcd']): ?><div><dt>Condição</dt><dd>Pessoa com deficiência</dd></div><?php endif; ?>
        </dl>
        <div class="table-wrap"><table class="table table-compact">
          <thead><tr><th>Prova</th><th>Data e horário</th><th>Local</th><th>Sala</th></tr></thead>
          <tbody>
          <?php foreach ($provas as $x): ?>
            <tr><td><b><?= e($x['prova']['codigo']) ?></b> <?= e($x['prova']['area']) ?></td>
              <td><?= $x['local'] ? dmyhm($x['local']['horario']) : dmy($x['prova']['data_prova']) ?></td>
              <td><?= $x['local'] ? e($x['local']['local_nome']) . '<br><small class="muted">' . e($x['local']['endereco']) . '</small>' : '<span class="muted">A definir</span>' ?></td>
              <td><?= $x['local'] ? e($x['local']['sala']) : '—' ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table></div>
      </div>
      <footer><div class="barcode" aria-hidden="true"></div><small>Leve este cartão e um documento oficial com foto.</small></footer>
    </article>
  <?php endif; ?>
<?php endif; ?>

<?php if ($tipo === 'gabarito'): foreach ($itens as $it): ?>
  <section class="card"><h3>Prova <?= e($it['prova']['codigo']) ?> — <?= e($it['prova']['area']) ?> <small class="muted"><?= e($it['cargo']['nome']) ?></small></h3>
    <div class="gab-grid">
      <?php foreach ($it['mapa'] as $q => $m): ?><div class="gab <?= $m['anulada'] ? 'gab-anulada' : '' ?>"><span><?= $q ?></span><b><?= $m['anulada'] ? '✕' : e($m['alt']) ?></b></div><?php endforeach; ?>
    </div>
    <?php if (array_filter($it['mapa'], function ($m) { return $m['anulada']; })): ?><p class="muted small">✕ = questão anulada (pontuação atribuída a todos os candidatos presentes).</p><?php endif; ?>
  </section>
<?php endforeach; endif; ?>

<?php if ($tipo === 'parcial'): foreach ($grupos as $g): if (!$g['rows']) continue; ?>
  <section class="card"><h3><?= e($g['cargo']['nome']) ?> <small class="muted">· notas por prova, em ordem de inscrição (sem classificação)</small></h3>
    <div class="table-wrap"><table class="table table-compact">
      <thead><tr><th>Inscrição</th><th>Candidato</th><?php foreach ($g['provas'] as $p): ?><th class="num"><?= e($p['codigo']) ?></th><?php endforeach; ?><th class="num">Nota</th></tr></thead>
      <tbody>
      <?php foreach ($g['rows'] as $r): ?>
        <tr><td><code><?= e($r['cand']['inscricao'] ?? '') ?></code></td><td><?= e($r['cand']['nome'] ?? '') ?></td>
          <?php foreach ($g['provas'] as $p): $d = $r['det'][$p['id']] ?? null; ?><td class="num"><?= $d ? ($d['ausente'] ? '<span class="muted">aus.</span>' : num($d['pontos'], 1)) : '—' ?></td><?php endforeach; ?>
          <td class="num"><b><?= num($r['nota_ponderada'], 1) ?></b></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </section>
<?php endforeach; endif; ?>

<?php if ($tipo === 'final'): ?>
  <form method="get" action="<?= BASE_URL ?>/index.php" class="card no-print filtro-final">
    <input type="hidden" name="r" value="site/final"><input type="hidden" name="id" value="<?= $c['id'] ?>">
    <label>Cargo<select name="cargo" data-autosubmit><?php foreach ($cargos as $cg): ?><option value="<?= $cg['id'] ?>" <?= sel($cargoId, $cg['id']) ?>><?= e($cg['nome']) ?></option><?php endforeach; ?></select></label>
    <label>Localidade<select name="loc" data-autosubmit><option value="">Todas</option><?php foreach ($locs as $l): ?><option value="<?= $l['id'] ?>" <?= sel($locId, $l['id']) ?>><?= e(Localidade::rotulo($l)) ?></option><?php endforeach; ?></select></label>
  </form>
  <?php if ($class): ?>
  <section class="card"><h3>Classificação</h3>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Pos.</th><th>Inscrição</th><th>Candidato</th><?php foreach ($provas as $p): ?><th class="num"><?= e($p['codigo']) ?></th><?php endforeach; ?><th class="num">Nota ponderada</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($class as $r): ?>
        <tr class="<?= $r['pos'] <= 3 ? 'podium p' . $r['pos'] : '' ?>"><td><span class="pos"><?= $r['pos'] ?>º</span></td><td><code><?= e($r['cand']['inscricao']) ?></code></td>
          <td><b><?= e($r['cand']['nome']) ?></b><br><small class="muted"><?= e(Localidade::rotulo(Localidade::find($r['cand']['localidade_id']))) ?><?= $r['cand']['pcd'] ? ' · PcD' : '' ?></small></td>
          <?php foreach ($provas as $p): ?><td class="num"><?= num($r['det'][$p['id']]['pontos'] ?? 0, 1) ?></td><?php endforeach; ?>
          <td class="num"><b><?= num($r['nota_ponderada'], 1) ?></b></td>
          <td><?php if ($r['criterio'] && strpos($r['criterio'], 'Desempate') === 0): ?><span class="badge badge-info" title="Empate com o candidato anterior"><?= e($r['criterio']) ?></span><?php endif; ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </section>
  <?php endif; ?>
  <?php if ($elim): ?>
  <details class="card"><summary><b>Candidatos não classificados (<?= count($elim) ?>)</b></summary>
    <div class="table-wrap"><table class="table table-compact mt"><tbody>
      <?php foreach ($elim as $r): ?><tr><td><code><?= e($r['cand']['inscricao']) ?></code></td><td><?= e($r['cand']['nome']) ?></td><td class="muted"><?= e($r['motivo']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </details>
  <?php endif; ?>
<?php endif; ?>

<?php endif; ?>
