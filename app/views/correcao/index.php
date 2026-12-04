<div class="page-head">
  <div><h2>Gabarito oficial e correção</h2><p class="muted">UC07 · exclusivo do Supervisor de Seleção</p></div>
  <form method="get" action="<?= BASE_URL ?>/index.php" class="inline-select">
    <input type="hidden" name="r" value="correcao/index">
    <label>Prova
      <select name="prova" data-autosubmit>
        <?php foreach ($provas as $p): ?><option value="<?= $p['id'] ?>" <?= sel($prova['id'] ?? '', $p['id']) ?>><?= e($p['codigo']) ?> — <?= e($p['cargo']['nome']) ?> (<?= e($p['area']) ?>)</option><?php endforeach; ?>
      </select>
    </label>
  </form>
</div>

<?php if (!$prova): ?><div class="card empty"><p>Nenhuma prova cadastrada.</p></div><?php else: ?>
<div class="grid-2 wide-left">
  <section class="card">
    <?php if ($prova['tipo'] === 'objetiva'): ?>
      <h3>Gabarito oficial — <?= e($prova['codigo']) ?> <small class="muted">(questões <?= (int)$prova['q_ini'] ?> a <?= (int)$prova['q_fim'] ?>)</small></h3>
      <form method="post" action="<?= url('correcao/gabarito') ?>" class="stack">
        <input type="hidden" name="prova_id" value="<?= $prova['id'] ?>">
        <div class="omr" data-name="gabarito" data-ini="<?= (int)$prova['q_ini'] ?>" data-n="<?= Prova::nQuestoes($prova) ?>" data-value="<?= e($texto) ?>"></div>
        <?php $mapa = GabaritoOficial::mapa($prova['id']); $anuladas = array_keys(array_filter($mapa, function ($m) { return $m['anulada']; })); ?>
        <?php if ($anuladas): ?><p class="muted small">Questões anuladas: <b><?= implode(', ', $anuladas) ?></b></p><?php endif; ?>
        <div class="form-actions"><button class="btn">Salvar gabarito</button></div>
      </form>
    <?php else: ?>
      <h3>Notas finais — <?= e($prova['codigo']) ?> <small class="muted">(<?= e(Prova::tipoNome($prova['tipo'])) ?> · 0 a 10)</small></h3>
      <form method="post" action="<?= url('correcao/notas') ?>" class="stack">
        <input type="hidden" name="prova_id" value="<?= $prova['id'] ?>">
        <div class="table-wrap"><table class="table table-compact">
          <thead><tr><th>Inscrição</th><th>Candidato</th><th class="num">Nota</th></tr></thead>
          <tbody>
          <?php foreach ($candidatos as $c): ?>
            <tr><td><code><?= e($c['inscricao']) ?></code></td><td><?= e($c['nome']) ?></td>
              <td class="num"><input class="nota-input" name="nota[<?= $c['id'] ?>]" inputmode="decimal" value="<?= $notas[$c['id']] !== null ? e(num($notas[$c['id']], 1)) : '' ?>" placeholder="—"></td></tr>
          <?php endforeach; if (!$candidatos): ?><tr><td colspan="3" class="empty-cell">Nenhum candidato presente.</td></tr><?php endif; ?>
          </tbody>
        </table></div>
        <div class="form-actions"><button class="btn">Salvar notas</button></div>
      </form>
    <?php endif; ?>
  </section>

  <section class="card">
    <h3>Executar correção</h3>
    <p class="muted small">Compara os gabaritos com o oficial, soma pontos × peso, aplica o mínimo de cada prova eliminatória e o mínimo do conjunto.</p>
    <ul class="formula">
      <?php foreach ($provasCargo as $p): ?><li><b><?= e($p['codigo']) ?></b> peso <?= num($p['peso'], 0) ?> · <?= $p['carater'] === 'eliminatoria' ? 'eliminatória (mín. ' . num($p['pct_min'], 0) . '%)' : 'classificatória' ?></li><?php endforeach; ?>
    </ul>
    <form method="post" action="<?= url('correcao/executar') ?>"><input type="hidden" name="prova_id" value="<?= $prova['id'] ?>"><button class="btn btn-block"><?= icone('refresh', 16) ?> Executar correção</button></form>
    <h4>Auditoria recente</h4>
    <ul class="audit">
      <?php foreach ($auditoria as $a): ?><li><time><?= e(substr($a['quando'], 5, 11)) ?></time> <b><?= e($a['usuario']) ?></b> — <?= e($a['acao']) ?></li><?php endforeach; if (!$auditoria): ?><li class="muted">Sem registros ainda.</li><?php endif; ?>
    </ul>
  </section>
</div>

<section class="card">
  <h3>Notas apuradas <small class="muted">(<?= count($resultados) ?> candidatos)</small></h3>
  <div class="table-wrap"><table class="table table-compact">
    <thead><tr><th>Inscrição</th><th>Candidato</th>
      <?php foreach ($provasCargo as $p): ?><th class="num"><?= e($p['codigo']) ?></th><?php endforeach; ?>
      <th class="num">Nota ponderada</th><th class="num">Conjunto</th><th>Situação</th></tr></thead>
    <tbody>
    <?php foreach ($resultados as $r): ?>
      <tr class="<?= $r['situacao'] === 'eliminado' ? 'row-elim' : '' ?>">
        <td><code><?= e($r['cand']['inscricao'] ?? '') ?></code></td><td><?= e($r['cand']['nome'] ?? '—') ?></td>
        <?php foreach ($provasCargo as $p): $d = $r['det'][$p['id']] ?? null; ?>
          <td class="num"><?= $d ? ($d['ausente'] ? '<span class="muted">aus.</span>' : num($d['pontos'], 1)) : '—' ?></td>
        <?php endforeach; ?>
        <td class="num"><b><?= num($r['nota_ponderada'], 1) ?></b></td><td class="num"><?= num($r['pct_conjunto'], 1) ?>%</td>
        <td><?= $r['situacao'] === 'eliminado' ? '<span class="badge badge-danger" title="' . e($r['motivo']) . '">Eliminado</span>' : '<span class="badge badge-ok">Classificável</span>' ?></td>
      </tr>
      <?php if ($r['situacao'] === 'eliminado'): ?><tr class="sub row-elim"><td></td><td colspan="<?= 5 + count($provasCargo) ?>"><small><?= e($r['motivo']) ?></small></td></tr><?php endif; ?>
    <?php endforeach; if (!$resultados): ?><tr><td colspan="<?= 5 + count($provasCargo) ?>" class="empty-cell">Execute a correção para ver as notas.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</section>
<?php endif; ?>
