<?php $novo = empty($cand['id']); $fora = $limite && hoje() > $limite; ?>
<div class="page-head"><div><h2><?= $novo ? 'Cadastro de candidato' : 'Editar candidato' ?></h2>
  <p class="muted">UC04 · cadastro permitido até <strong><?= dmy($limite) ?></strong> (término das inscrições + 5 dias) · nº de inscrição gerado automaticamente</p></div></div>

<?php if ($novo && $fora): ?>
  <div class="banner banner-warning"><?= icone('alert', 18) ?><span><strong>Prazo para cadastramento de candidatos encerrado.</strong> A data do sistema é <?= dmy(hoje()) ?>.
  <?= Config::rigido() ? 'O cadastro está bloqueado.' : 'No modo livre você ainda pode cadastrar.' ?> Use a data do sistema (topo) para simular o período de inscrições.</span></div>
<?php endif; ?>

<form method="post" action="<?= url('candidato/salvar') ?>" class="stack">
  <input type="hidden" name="id" value="<?= (int)($cand['id'] ?? 0) ?>">
  <section class="card">
    <h3>Dados pessoais</h3>
    <div class="form-grid">
      <label class="span-2">Nome completo<input name="nome" value="<?= v($cand, 'nome') ?>"></label>
      <label>CPF<input name="cpf" data-mask="cpf" value="<?= v($cand, 'cpf') ?>" placeholder="000.000.000-00"></label>
      <label>Data de nascimento<input type="date" name="nascimento" value="<?= v($cand, 'nascimento') ?>"></label>
      <label>Sexo<select name="sexo"><option value="">—</option><?php foreach (['Feminino', 'Masculino', 'Outro'] as $s): ?><option <?= sel($cand['sexo'] ?? '', $s) ?>><?= $s ?></option><?php endforeach; ?></select></label>
      <label>Telefone<input name="telefone" data-mask="tel" value="<?= v($cand, 'telefone') ?>" placeholder="(00) 00000-0000"></label>
      <label class="span-2">E-mail<input type="email" name="email" value="<?= v($cand, 'email') ?>"></label>
    </div>
  </section>

  <section class="card">
    <h3>Endereço</h3>
    <div class="form-grid">
      <label class="span-2">Logradouro<input name="logradouro" value="<?= v($cand, 'logradouro') ?>"></label>
      <label>Número<input name="numero" value="<?= v($cand, 'numero') ?>"></label>
      <label>Complemento<input name="complemento" value="<?= v($cand, 'complemento') ?>"></label>
      <label>Bairro<input name="bairro" value="<?= v($cand, 'bairro') ?>"></label>
      <label>CEP<input name="cep" data-mask="cep" value="<?= v($cand, 'cep') ?>" placeholder="00000-000"></label>
      <label>Cidade<input name="cidade" value="<?= v($cand, 'cidade') ?>"></label>
      <label>UF<input name="uf" maxlength="2" value="<?= v($cand, 'uf') ?>"></label>
    </div>
  </section>

  <section class="card">
    <h3>Inscrição</h3>
    <div class="form-grid">
      <label>Cargo
        <select name="cargo_id" id="sel-cargo"><option value="">Selecione…</option>
          <?php foreach ($cargos as $cg): ?><option value="<?= $cg['id'] ?>" <?= sel($cand['cargo_id'] ?? '', $cg['id']) ?>><?= e($cg['nome']) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Localidade escolhida
        <select name="localidade_id" id="sel-loc"><option value="">Selecione…</option>
          <?php foreach ($cargos as $cg) foreach ($cg['locs'] as $l): ?><option value="<?= $l['id'] ?>" data-cargo="<?= $cg['id'] ?>" <?= sel($cand['localidade_id'] ?? '', $l['id']) ?>><?= e(Localidade::rotulo($l)) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label class="check span-2"><input type="checkbox" name="pcd" value="1" id="chk-pcd" <?= chk(!empty($cand['pcd'])) ?>> Candidato com deficiência física</label>
      <label class="span-2" id="box-def" <?= empty($cand['pcd']) ? 'hidden' : '' ?>>Qual deficiência?<input name="deficiencia" value="<?= v($cand, 'deficiencia') ?>" placeholder="Ex.: Deficiência física — membro inferior"></label>
    </div>
    <?php if (!$novo): ?><p class="muted small">Nº de inscrição: <code><?= e($cand['inscricao'] ?? '') ?></code></p><?php endif; ?>
  </section>
  <div class="form-actions"><a class="btn btn-ghost" href="<?= url('candidato/index') ?>">Cancelar</a><button class="btn">Salvar candidato</button></div>
</form>
