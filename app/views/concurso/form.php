<?php $novo = empty($c['id']); ?>
<div class="page-head"><div><h2><?= $novo ? 'Cadastro de concurso' : 'Editar concurso' ?></h2><p class="muted">UC02 · dados do edital fornecidos pela empresa-objeto</p></div></div>
<form method="post" action="<?= url('concurso/salvar') ?>" class="stack">
  <input type="hidden" name="id" value="<?= (int)($c['id'] ?? 0) ?>">
  <section class="card">
    <h3>Edital</h3>
    <div class="form-grid">
      <label class="span-2">Empresa-objeto (ou órgão)<input name="empresa" value="<?= v($c, 'empresa') ?>" placeholder="Ex.: Companhia de Saneamento do Planalto — CSP"></label>
      <label>Nº do edital<input name="edital" value="<?= v($c, 'edital') ?>" placeholder="01/2026"></label>
      <label>Data de publicação<input type="date" name="data_publicacao" value="<?= v($c, 'data_publicacao') ?>"></label>
      <label>Taxa de inscrição (R$)<input name="taxa" inputmode="decimal" value="<?= v($c, 'taxa') ?>" placeholder="85,00"></label>
      <label>% mínimo do conjunto de provas<input name="pct_conjunto" inputmode="decimal" value="<?= v($c, 'pct_conjunto', '30') ?>"></label>
      <label>Início das inscrições<input type="date" name="inscricao_inicio" value="<?= v($c, 'inscricao_inicio') ?>"></label>
      <label>Término das inscrições<input type="date" name="inscricao_fim" value="<?= v($c, 'inscricao_fim') ?>"></label>
    </div>
  </section>

  <?php if ($novo): ?>
  <section class="card">
    <h3>Cargo e localidades</h3>
    <p class="muted small">Informe o cargo e as localidades de trabalho com as vagas. Outros cargos podem ser adicionados depois, na tela do concurso.</p>
    <label>Cargo<input name="cargo" value="<?= e($cargo) ?>" placeholder="Ex.: Analista de Sistemas"></label>
    <div class="rows" id="rows-loc">
      <div class="rows-head"><span>UF</span><span>Município</span><span>Vagas totais</span><span>Vagas PcD</span><span></span></div>
      <?php foreach ($locs as $l): ?>
        <div class="row-item">
          <input name="uf[]" maxlength="2" value="<?= v($l, 'uf') ?>" placeholder="RJ">
          <input name="municipio[]" value="<?= v($l, 'municipio') ?>" placeholder="Rio de Janeiro">
          <input name="vagas[]" inputmode="numeric" value="<?= v($l, 'vagas') ?>" placeholder="5">
          <input name="vagas_pcd[]" inputmode="numeric" value="<?= v($l, 'vagas_pcd') ?>" placeholder="1">
          <button type="button" class="icon-btn danger" data-remove-row title="Remover"><?= icone('x', 16) ?></button>
        </div>
      <?php endforeach; ?>
    </div>
    <template id="tpl-loc"><div class="row-item">
      <input name="uf[]" maxlength="2" placeholder="MG"><input name="municipio[]" placeholder="Município"><input name="vagas[]" inputmode="numeric" placeholder="0"><input name="vagas_pcd[]" inputmode="numeric" placeholder="0">
      <button type="button" class="icon-btn danger" data-remove-row title="Remover"><?= icone('x', 16) ?></button></div></template>
    <button type="button" class="btn btn-sm btn-soft" data-add-row="#rows-loc" data-template="#tpl-loc"><?= icone('plus', 14) ?> Adicionar localidade</button>
  </section>
  <?php endif; ?>

  <div class="form-actions">
    <a class="btn btn-ghost" href="<?= url('concurso/index') ?>">Cancelar</a>
    <button class="btn">Salvar</button>
  </div>
</form>
