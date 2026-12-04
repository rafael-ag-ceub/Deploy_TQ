<div class="page-head">
  <div><h2>Provas, questões e desempate</h2><p class="muted">UC03 · provas de cada cargo e ordem de desempate</p></div>
  <form method="get" action="<?= BASE_URL ?>/index.php" class="inline-select">
    <input type="hidden" name="r" value="prova/index">
    <label>Cargo
      <select name="cargo" data-autosubmit>
        <?php foreach ($cargos as $cg): ?><option value="<?= $cg['id'] ?>" <?= sel($cargoId, $cg['id']) ?>><?= e($cg['nome']) ?> — Edital <?= e($cg['concurso']['edital']) ?></option><?php endforeach; ?>
      </select>
    </label>
  </form>
</div>

<?php if (!$cargoId): ?>
  <div class="card empty"><p>Cadastre um concurso com cargo antes de cadastrar provas.</p><a class="btn" href="<?= url('concurso/novo') ?>">Novo concurso</a></div>
<?php else: ?>
<div class="card table-wrap">
  <table class="table table-compact">
    <thead><tr><th>Prova</th><th>Tipo</th><th>Área</th><th class="num">Questões</th><th class="num">Pts/questão</th><th class="num">Peso</th><th>Caráter</th><th>Data</th><th class="num">% mín.</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($provas as $p): ?>
      <tr>
        <td><b><?= e($p['codigo']) ?></b></td>
        <td><?= e(Prova::tipoNome($p['tipo'])) ?></td>
        <td><?= e($p['area']) ?></td>
        <td class="num"><?= $p['tipo'] === 'pratica' ? '—' : ($p['q_ini'] !== null ? e($p['q_ini']) . '–' . e($p['q_fim']) : '—') ?></td>
        <td class="num"><?= $p['tipo'] === 'objetiva' ? num($p['pontos_questao'], 1) : '—' ?></td>
        <td class="num"><?= num($p['peso'], 0) ?></td>
        <td><span class="badge <?= $p['carater'] === 'eliminatoria' ? 'badge-danger' : 'badge-info' ?>"><?= $p['carater'] === 'eliminatoria' ? 'Eliminatória' : 'Classificatória' ?></span></td>
        <td><?= dmy($p['data_prova']) ?></td>
        <td class="num"><?= num($p['pct_min'], 0) ?>%</td>
        <td class="actions">
          <a class="icon-btn" title="Editar" href="<?= url('prova/index', ['cargo' => $cargoId, 'edit' => $p['id']]) ?>"><?= icone('edit', 16) ?></a>
          <form method="post" action="<?= url('prova/excluir') ?>" data-confirm="Excluir a prova <?= e($p['codigo']) ?>?"><input type="hidden" name="id" value="<?= $p['id'] ?>"><input type="hidden" name="cargo_id" value="<?= $cargoId ?>"><button class="icon-btn danger"><?= icone('trash', 16) ?></button></form>
        </td>
      </tr>
    <?php endforeach; if (!$provas): ?><tr><td colspan="10" class="empty-cell">Nenhuma prova cadastrada para este cargo.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<div class="grid-2">
  <section class="card">
    <h3><?= $edit ? 'Editar prova ' . e($edit['codigo']) : 'Nova prova' ?></h3>
    <form method="post" action="<?= url('prova/salvar') ?>" class="stack" id="form-prova">
      <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>"><input type="hidden" name="cargo_id" value="<?= $cargoId ?>">
      <div class="form-grid cols-3">
        <label>Código<input name="codigo" value="<?= e($edit['codigo'] ?? $proximo) ?>"></label>
        <label>Tipo
          <select name="tipo" id="tipo-prova">
            <?php foreach (['objetiva' => 'Objetiva', 'discursiva' => 'Discursiva', 'pratica' => 'Prática'] as $k => $n): ?><option value="<?= $k ?>" <?= sel($edit['tipo'] ?? 'objetiva', $k) ?>><?= $n ?></option><?php endforeach; ?>
          </select>
        </label>
        <label>Caráter
          <select name="carater"><option value="eliminatoria" <?= sel($edit['carater'] ?? 'eliminatoria', 'eliminatoria') ?>>Eliminatória</option><option value="classificatoria" <?= sel($edit['carater'] ?? '', 'classificatoria') ?>>Classificatória</option></select>
        </label>
        <label class="span-3">Área de conhecimento<input name="area" value="<?= v($edit, 'area') ?>" placeholder="Ex.: Conhecimentos Específicos"></label>
        <label data-q>Questão inicial<input name="q_ini" inputmode="numeric" value="<?= v($edit, 'q_ini') ?>"></label>
        <label data-q>Questão final<input name="q_fim" inputmode="numeric" value="<?= v($edit, 'q_fim') ?>"></label>
        <label data-pq>Pontos por questão<input name="pontos_questao" inputmode="decimal" value="<?= v($edit, 'pontos_questao', '1') ?>"></label>
        <label>Peso<input name="peso" inputmode="decimal" value="<?= v($edit, 'peso', '1') ?>"></label>
        <label>Data de realização<input type="date" name="data_prova" value="<?= v($edit, 'data_prova') ?>"></label>
        <label>% mínimo (eliminação)<input name="pct_min" inputmode="decimal" value="<?= v($edit, 'pct_min', '20') ?>"></label>
      </div>
      <p class="muted small" id="dica-pratica" hidden>Prova prática: sem número de questões — apenas a nota final (0 a 10) é registrada.</p>
      <div class="form-actions">
        <?php if ($edit): ?><a class="btn btn-ghost" href="<?= url('prova/index', ['cargo' => $cargoId]) ?>">Cancelar</a><?php endif; ?>
        <button class="btn"><?= $edit ? 'Salvar alterações' : 'Cadastrar prova' ?></button>
      </div>
    </form>
  </section>

  <section class="card">
    <h3>Critérios de desempate</h3>
    <p class="muted small">Marque as provas e <strong>arraste</strong> para definir a ordem. Persistindo o empate, o sistema aplica o candidato <strong>mais idoso</strong>.</p>
    <form method="post" action="<?= url('prova/desempate') ?>" class="stack">
      <input type="hidden" name="cargo_id" value="<?= $cargoId ?>">
      <ul class="sortable" id="sortable">
        <?php foreach ($desempate as $p): ?>
          <li draggable="true">
            <span class="grip"><?= icone('grip', 16) ?></span>
            <label class="check"><input type="checkbox" name="ordem[]" value="<?= $p['id'] ?>" <?= chk($p['ordem_desempate']) ?>> <b><?= e($p['codigo']) ?></b> <span class="muted"><?= e($p['area']) ?></span></label>
          </li>
        <?php endforeach; ?>
        <li class="fixed"><span class="grip"><?= icone('shield', 16) ?></span><span><b>Candidato mais idoso</b> <span class="muted">(critério final automático)</span></span></li>
      </ul>
      <div class="form-actions"><button class="btn">Salvar critérios</button></div>
    </form>
  </section>
</div>
<?php endif; ?>
