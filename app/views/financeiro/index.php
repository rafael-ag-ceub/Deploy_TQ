<div class="page-head"><div><h2>Relatório financeiro</h2><p class="muted">UC11 · pagamentos das taxas de inscrição informados pelos bancos conveniados</p></div></div>

<div class="grid-2 wide-left">
  <section class="card">
    <h3>Gerar relatório</h3>
    <form method="get" action="<?= BASE_URL ?>/index.php" class="stack">
      <input type="hidden" name="r" value="financeiro/index"><input type="hidden" name="gerar" value="1">
      <div class="form-grid">
        <label class="span-2">Concurso<input value="<?= $c ? 'Edital ' . e($c['edital']) . ' — ' . e($c['empresa']) : '—' ?>" disabled></label>
        <label>Período — de<input type="date" name="ini" value="<?= e($ini) ?>"></label>
        <label>até<input type="date" name="fim" value="<?= e($fim) ?>"></label>
        <label class="span-2">Banco<select name="banco"><option value="">Todos os bancos</option><?php foreach ($bancos as $b): ?><option <?= sel($banco, $b) ?>><?= e($b) ?></option><?php endforeach; ?></select></label>
      </div>
      <button class="btn"><?= icone('dollar', 16) ?> Gerar relatório</button>
    </form>

    <?php if ($gerar): ?>
      <div class="report">
        <?php if ($erro): ?>
          <div class="banner banner-danger"><?= icone('alert', 18) ?><span><?= e($erro) ?></span></div>
        <?php else: $totQ = 0; $totV = 0; $max = max([1] + array_column($linhas, 'valor')); ?>
          <?php foreach ($linhas as $l): $totQ += $l['quantidade']; $totV += $l['valor']; ?>
            <div class="bar-row"><div class="bar-top"><b><?= e($l['banco']) ?></b><span><?= (int)$l['quantidade'] ?> inscrições pagas</span><strong><?= money($l['valor']) ?></strong></div>
              <div class="meter big"><i style="width:<?= round($l['valor'] / $max * 100) ?>%"></i></div></div>
          <?php endforeach; if (!$linhas): ?><p class="muted">Nenhum pagamento no período.</p><?php endif; ?>
          <div class="total-row"><span>Total geral</span><span><?= $totQ ?> inscrições</span><strong><?= money($totV) ?></strong></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="card">
    <h3>Bancos conveniados <small class="muted">(simulação)</small></h3>
    <p class="muted small">Os valores vêm dos lotes enviados pelos bancos, sem digitação manual no relatório (RNF009).</p>
    <form method="post" action="<?= url('financeiro/simular') ?>" class="stack">
      <label>Simular banco fora do ar
        <select name="banco_fora" data-autosubmit><option value="">Todos online</option><?php foreach ($bancos as $b): ?><option <?= sel($fora, $b) ?>><?= e($b) ?></option><?php endforeach; ?></select>
      </label>
    </form>
    <h4>Lotes recebidos</h4>
    <div class="table-wrap"><table class="table table-compact">
      <thead><tr><th>Banco</th><th>Data</th><th class="num">Qtd.</th><th class="num">Valor</th></tr></thead>
      <tbody><?php foreach ($lotes as $l): ?><tr><td><?= e($l['banco']) ?></td><td><?= dmy($l['data_pagamento']) ?></td><td class="num"><?= (int)$l['quantidade'] ?></td><td class="num"><?= money($l['quantidade'] * $l['valor_unitario']) ?></td></tr><?php endforeach; ?></tbody>
    </table></div>
    <details class="mt"><summary>Receber novo lote</summary>
      <form method="post" action="<?= url('financeiro/lancar') ?>" class="form-grid mt">
        <label>Banco<input name="banco" placeholder="Banco A"></label><label>Data<input type="date" name="data_pagamento"></label>
        <label>Quantidade<input name="quantidade" inputmode="numeric"></label><label>Valor unitário<input name="valor_unitario" inputmode="decimal" value="<?= $c ? e($c['taxa']) : '' ?>"></label>
        <button class="btn btn-sm span-2">Registrar lote</button>
      </form>
    </details>
  </section>
</div>
