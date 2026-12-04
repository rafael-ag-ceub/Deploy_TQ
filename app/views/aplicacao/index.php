<div class="page-head">
  <div><h2>Ausências e gabaritos dos candidatos</h2><p class="muted">UC06 · Departamento de Resultados, após a aplicação de cada prova</p></div>
  <form method="get" action="<?= BASE_URL ?>/index.php" class="inline-select">
    <input type="hidden" name="r" value="aplicacao/index">
    <label>Prova
      <select name="prova" data-autosubmit>
        <?php foreach ($provas as $p): ?><option value="<?= $p['id'] ?>" <?= sel($prova['id'] ?? '', $p['id']) ?>><?= e($p['codigo']) ?> — <?= e($p['cargo']['nome']) ?> (<?= e($p['area']) ?>)</option><?php endforeach; ?>
      </select>
    </label>
  </form>
</div>

<?php if (!$prova): ?><div class="card empty"><p>Nenhuma prova cadastrada.</p></div><?php else:
  $objetiva = $prova['tipo'] === 'objetiva'; $n = Prova::nQuestoes($prova);
  $presentes = count(array_filter($registros, function ($r) { return $r['situacao'] === 'presente'; }));
  $ausentes = count($registros) - $presentes; ?>
<div class="grid-2 wide-left">
  <section class="card">
    <h3>Registrar candidato</h3>
    <form method="post" action="<?= url('aplicacao/salvar') ?>" class="stack" id="form-aplic">
      <input type="hidden" name="prova_id" value="<?= $prova['id'] ?>">
      <div class="form-grid cols-2">
        <label>Nº de inscrição<input name="inscricao" list="lista-insc" value="<?= e($insc) ?>" placeholder="2026000001" autocomplete="off"></label>
        <fieldset class="seg">
          <legend>Situação</legend>
          <label><input type="radio" name="situacao" value="presente" <?= chk(!$atual || $atual['situacao'] === 'presente') ?>><span>Presente</span></label>
          <label><input type="radio" name="situacao" value="ausente" <?= chk($atual && $atual['situacao'] === 'ausente') ?>><span>Ausente</span></label>
        </fieldset>
      </div>
      <?php if ($cand): ?><p class="found"><?= icone('check', 16) ?> <?= e($cand['nome']) ?></p><?php endif; ?>
      <?php if ($objetiva): ?>
        <div id="bloco-respostas">
          <label>Cartão-resposta <span class="muted small">(clique nas bolhas ou cole a sequência, ex.: ABCDE…)</span></label>
          <div class="omr" data-name="respostas" data-ini="<?= (int)$prova['q_ini'] ?>" data-n="<?= $n ?>" data-value="<?= e($atual['respostas'] ?? '') ?>"></div>
        </div>
      <?php else: ?>
        <p class="muted small">Prova <?= e(Prova::tipoNome($prova['tipo'])) ?>: registre apenas a presença ou ausência. A nota final é lançada pelo Supervisor em “Gabarito oficial e correção”.</p>
      <?php endif; ?>
      <div class="form-actions"><button class="btn">Salvar</button></div>
    </form>
    <datalist id="lista-insc"><?php foreach (Candidato::all(['cargo_id' => $prova['cargo_id']], 'inscricao') as $c): ?><option value="<?= e($c['inscricao']) ?>"><?= e($c['nome']) ?></option><?php endforeach; ?></datalist>
  </section>

  <section class="card">
    <h3>Registros da prova <?= e($prova['codigo']) ?></h3>
    <div class="mini-stats"><span><b><?= $presentes ?></b> presentes</span><span><b><?= $ausentes ?></b> ausentes</span><span><b><?= max(0, $esperados - count($registros)) ?></b> sem registro</span></div>
    <div class="table-wrap"><table class="table table-compact">
      <thead><tr><th>Inscrição</th><th>Candidato</th><th>Situação</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($registros as $r): ?>
        <tr>
          <td><a href="<?= url('aplicacao/index', ['prova' => $prova['id'], 'insc' => $r['cand']['inscricao']]) ?>"><code><?= e($r['cand']['inscricao']) ?></code></a></td>
          <td><?= e($r['cand']['nome']) ?></td>
          <td><span class="badge <?= $r['situacao'] === 'ausente' ? 'badge-danger' : 'badge-ok' ?>"><?= $r['situacao'] === 'ausente' ? 'Ausente' : 'Presente' ?></span></td>
          <td class="actions"><form method="post" action="<?= url('aplicacao/excluir') ?>" data-confirm="Remover este registro?"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="prova_id" value="<?= $prova['id'] ?>"><button class="icon-btn danger"><?= icone('trash', 14) ?></button></form></td>
        </tr>
      <?php endforeach; if (!$registros): ?><tr><td colspan="4" class="empty-cell">Nenhum registro.</td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </section>
</div>
<?php endif; ?>
