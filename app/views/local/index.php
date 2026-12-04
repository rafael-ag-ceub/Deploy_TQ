<div class="page-head">
  <div><h2>Locais de prova e alocação</h2><p class="muted">UC05 · salas, capacidades e distribuição dos candidatos</p></div>
  <form method="get" action="<?= BASE_URL ?>/index.php" class="inline-select">
    <input type="hidden" name="r" value="local/index">
    <label>Prova
      <select name="prova" data-autosubmit>
        <?php foreach ($provas as $p): ?><option value="<?= $p['id'] ?>" <?= sel($prova['id'] ?? '', $p['id']) ?>><?= e($p['codigo']) ?> — <?= e($p['cargo']['nome']) ?> (<?= e($p['area']) ?>)</option><?php endforeach; ?>
      </select>
    </label>
  </form>
</div>

<?php if (!$prova): ?><div class="card empty"><p>Cadastre provas antes de definir os locais.</p></div><?php else: ?>
<section class="stats stats-4">
  <div class="stat"><div><b><?= $inscritos ?></b><small>Candidatos do cargo</small></div></div>
  <div class="stat"><div><b><?= $capacidade ?></b><small>Capacidade das salas</small></div></div>
  <div class="stat"><div><b><?= $alocados ?></b><small>Candidatos alocados</small></div></div>
  <div class="stat <?= $inscritos > $capacidade ? 'stat-alert' : '' ?>"><div><b><?= max(0, $inscritos - $alocados) ?></b><small>Sem local</small></div></div>
</section>

<div class="card">
  <div class="card-head"><h3>Salas cadastradas — <?= e($prova['codigo']) ?></h3>
    <form method="post" action="<?= url('local/alocar') ?>"><input type="hidden" name="prova_id" value="<?= $prova['id'] ?>"><button class="btn"><?= icone('users', 16) ?> Alocar candidatos</button></form>
  </div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Local</th><th>Endereço</th><th>Sala</th><th>Localidade</th><th>Horário</th><th>Ocupação</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($locais as $l): $pct = (int)$l['capacidade'] ? min(100, round($l['ocupacao'] / $l['capacidade'] * 100)) : 0; ?>
      <tr>
        <td><b><?= e($l['local_nome']) ?></b></td><td><?= e($l['endereco']) ?></td><td><?= e($l['sala']) ?></td>
        <td><?= $l['localidade_id'] ? e(Localidade::rotulo(Localidade::find($l['localidade_id']))) : 'Qualquer' ?></td>
        <td><?= dmyhm($l['horario']) ?></td>
        <td style="min-width:130px"><div class="meter"><i style="width:<?= $pct ?>%"></i></div><small><?= (int)$l['ocupacao'] ?> / <?= (int)$l['capacidade'] ?></small></td>
        <td class="actions">
          <a class="icon-btn" href="<?= url('local/index', ['prova' => $prova['id'], 'edit' => $l['id']]) ?>"><?= icone('edit', 16) ?></a>
          <form method="post" action="<?= url('local/excluir') ?>" data-confirm="Excluir esta sala?"><input type="hidden" name="id" value="<?= $l['id'] ?>"><input type="hidden" name="prova_id" value="<?= $prova['id'] ?>"><button class="icon-btn danger"><?= icone('trash', 16) ?></button></form>
        </td>
      </tr>
      <?php if (!empty($alocs[$l['id']])): ?><tr class="sub"><td colspan="7"><details><summary><?= count($alocs[$l['id']]) ?> candidato(s) nesta sala</summary><div class="chip-row"><?php foreach ($alocs[$l['id']] as $c): ?><span class="chip"><?= e($c['nome']) ?></span><?php endforeach; ?></div></details></td></tr><?php endif; ?>
    <?php endforeach; if (!$locais): ?><tr><td colspan="7" class="empty-cell">Nenhum local cadastrado para esta prova.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>

<section class="card">
  <h3><?= $edit ? 'Editar local' : 'Novo local de prova' ?></h3>
  <form method="post" action="<?= url('local/salvar') ?>" class="stack">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>"><input type="hidden" name="prova_id" value="<?= $prova['id'] ?>">
    <div class="form-grid">
      <label>Local<input name="local_nome" value="<?= v($edit, 'local_nome') ?>" placeholder="Colégio Estadual Central"></label>
      <label class="span-2">Endereço<input name="endereco" value="<?= v($edit, 'endereco') ?>" placeholder="Av. Presidente Vargas, 1000 — Centro"></label>
      <label>Sala<input name="sala" value="<?= v($edit, 'sala') ?>" placeholder="101"></label>
      <label>Capacidade<input name="capacidade" inputmode="numeric" value="<?= v($edit, 'capacidade', '40') ?>"></label>
      <label>Localidade da sala
        <select name="localidade_id"><option value="">Qualquer</option>
          <?php foreach ($localidades as $l): ?><option value="<?= $l['id'] ?>" <?= sel($edit['localidade_id'] ?? '', $l['id']) ?>><?= e(Localidade::rotulo($l)) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Horário<input type="datetime-local" name="horario" value="<?= e(str_replace(' ', 'T', $edit['horario'] ?? ($prova['data_prova'] ? $prova['data_prova'] . ' 08:00' : ''))) ?>"></label>
    </div>
    <p class="muted small">A capacidade da sala é um dado auxiliar usado na alocação automática (premissa do grupo).</p>
    <div class="form-actions"><?php if ($edit): ?><a class="btn btn-ghost" href="<?= url('local/index', ['prova' => $prova['id']]) ?>">Cancelar</a><?php endif; ?><button class="btn">Salvar local</button></div>
  </form>
</section>
<?php endif; ?>
