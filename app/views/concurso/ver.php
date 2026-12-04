<div class="page-head">
  <div><h2>Edital nº <?= e($c['edital']) ?></h2><p class="muted"><?= e($c['empresa']) ?></p></div>
  <div class="head-actions">
    <a class="btn btn-ghost" href="<?= url('concurso/editar', ['id' => $c['id']]) ?>"><?= icone('edit', 16) ?> Editar</a>
    <a class="btn btn-soft" href="<?= url('site/concurso', ['id' => $c['id']]) ?>" target="_blank"><?= icone('globe', 16) ?> Ver no site</a>
  </div>
</div>

<section class="stats stats-4">
  <div class="stat"><div><b><?= dmy($c['data_publicacao']) ?></b><small>Publicação do edital</small></div></div>
  <div class="stat"><div><b><?= dmy($c['inscricao_inicio']) ?> – <?= dmy($c['inscricao_fim']) ?></b><small>Período de inscrições</small></div></div>
  <div class="stat"><div><b><?= money($c['taxa']) ?></b><small>Taxa de inscrição</small></div></div>
  <div class="stat"><div><b><?= num($c['pct_conjunto'], 0) ?>%</b><small>Mínimo do conjunto de provas</small></div></div>
</section>

<?php foreach ($cargos as $cg): ?>
<section class="card">
  <div class="card-head">
    <h3><?= e($cg['nome']) ?></h3>
    <div class="head-actions">
      <?php foreach ($cg['provas'] as $p): ?><a class="chip" href="<?= url('prova/index', ['cargo' => $cg['id'], 'edit' => $p['id']]) ?>"><?= e($p['codigo']) ?></a><?php endforeach; ?>
      <form method="post" action="<?= url('concurso/delcargo') ?>" data-confirm="Excluir o cargo, suas localidades e provas?"><input type="hidden" name="id" value="<?= $cg['id'] ?>"><input type="hidden" name="concurso_id" value="<?= $c['id'] ?>"><button class="icon-btn danger" title="Excluir cargo"><?= icone('trash', 16) ?></button></form>
    </div>
  </div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Localidade</th><th class="num">Vagas totais</th><th class="num">Vagas PcD</th><th class="num">Inscritos</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($cg['locs'] as $l): ?>
      <tr><td><?= e(Localidade::rotulo($l)) ?></td><td class="num"><?= (int)$l['vagas'] ?></td><td class="num"><?= (int)$l['vagas_pcd'] ?></td>
        <td class="num"><?= Candidato::count(['localidade_id' => $l['id']]) ?></td>
        <td class="actions"><form method="post" action="<?= url('concurso/dellocalidade') ?>" data-confirm="Excluir esta localidade?"><input type="hidden" name="id" value="<?= $l['id'] ?>"><input type="hidden" name="concurso_id" value="<?= $c['id'] ?>"><button class="icon-btn danger"><?= icone('trash', 16) ?></button></form></td></tr>
    <?php endforeach; if (!$cg['locs']): ?><tr><td colspan="5" class="empty-cell">Sem localidades.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <form method="post" action="<?= url('concurso/addlocalidade') ?>" class="inline-add">
    <input type="hidden" name="cargo_id" value="<?= $cg['id'] ?>"><input type="hidden" name="concurso_id" value="<?= $c['id'] ?>">
    <input name="uf[]" maxlength="2" placeholder="UF" class="w-uf"><input name="municipio[]" placeholder="Município"><input name="vagas[]" inputmode="numeric" placeholder="Vagas"><input name="vagas_pcd[]" inputmode="numeric" placeholder="PcD">
    <button class="btn btn-sm btn-soft"><?= icone('plus', 14) ?> Localidade</button>
  </form>
</section>
<?php endforeach; ?>

<section class="card">
  <h3>Adicionar cargo</h3>
  <form method="post" action="<?= url('concurso/addcargo') ?>" class="stack">
    <input type="hidden" name="concurso_id" value="<?= $c['id'] ?>">
    <label>Cargo<input name="cargo" placeholder="Ex.: Técnico em Saneamento"></label>
    <div class="rows" id="rows-loc">
      <div class="rows-head"><span>UF</span><span>Município</span><span>Vagas totais</span><span>Vagas PcD</span><span></span></div>
      <div class="row-item"><input name="uf[]" maxlength="2" placeholder="DF"><input name="municipio[]" placeholder="Brasília"><input name="vagas[]" inputmode="numeric" placeholder="0"><input name="vagas_pcd[]" inputmode="numeric" placeholder="0">
        <button type="button" class="icon-btn danger" data-remove-row title="Remover"><?= icone('x', 16) ?></button></div>
    </div>
    <template id="tpl-loc"><div class="row-item"><input name="uf[]" maxlength="2" placeholder="UF"><input name="municipio[]" placeholder="Município"><input name="vagas[]" inputmode="numeric" placeholder="0"><input name="vagas_pcd[]" inputmode="numeric" placeholder="0">
      <button type="button" class="icon-btn danger" data-remove-row title="Remover"><?= icone('x', 16) ?></button></div></template>
    <div class="form-actions left"><button type="button" class="btn btn-sm btn-soft" data-add-row="#rows-loc" data-template="#tpl-loc"><?= icone('plus', 14) ?> Localidade</button><button class="btn btn-sm">Salvar cargo</button></div>
  </form>
</section>
