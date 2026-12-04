<div class="page-head"><div><h2>Recursos</h2><p class="muted">UC08 · cadastro (Resultados) e julgamento (Supervisor)</p></div></div>
<div class="grid-2 wide-right">
  <section class="card">
    <h3>Novo recurso</h3>
    <form method="post" action="<?= url('recurso/salvar') ?>" class="stack">
      <label>Nº de inscrição<input name="inscricao" placeholder="2026000001"></label>
      <label>Prova
        <select name="prova_id"><?php foreach ($provas as $p): if ($p['tipo'] !== 'objetiva') continue; ?><option value="<?= $p['id'] ?>"><?= e($p['codigo']) ?> — questões <?= (int)$p['q_ini'] ?> a <?= (int)$p['q_fim'] ?></option><?php endforeach; ?></select>
      </label>
      <label>Questão de referência<input name="questao" inputmode="numeric" placeholder="21"></label>
      <button class="btn">Salvar recurso</button>
    </form>
  </section>

  <section class="card">
    <h3>Recursos interpostos <small class="muted">(<?= count($lista) ?>)</small></h3>
    <?php foreach ($lista as $r): $emAnalise = $r['situacao'] === 'Em análise'; ?>
      <article class="recurso <?= $emAnalise ? 'is-open' : '' ?>">
        <header>
          <div><b><?= e($r['cand']['nome'] ?? '—') ?></b> <code><?= e($r['cand']['inscricao'] ?? '') ?></code><br>
            <small class="muted">Prova <?= e($r['prova']['codigo'] ?? '?') ?> · questão <?= (int)$r['questao'] ?> · <?= dmyhm($r['criado_em']) ?></small></div>
          <span class="badge <?= $emAnalise ? 'badge-warn' : ($r['situacao'] === 'Indeferido' ? 'badge-danger' : 'badge-ok') ?>"><?= e($r['situacao']) ?></span>
        </header>
        <?php if ($emAnalise): ?>
          <form method="post" action="<?= url('recurso/julgar') ?>" class="julgar">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <select name="resultado" data-julgar>
              <option value="indeferido">Indeferido</option><option value="alterar">Mudança de gabarito</option><option value="anular">Anular questão</option>
            </select>
            <select name="nova_alternativa" data-nova hidden><?php foreach (['A', 'B', 'C', 'D', 'E'] as $a): ?><option><?= $a ?></option><?php endforeach; ?></select>
            <button class="btn btn-sm">Registrar resultado</button>
            <button class="icon-btn danger" formaction="<?= url('recurso/excluir') ?>" data-confirm-btn="Remover este recurso?" title="Remover"><?= icone('trash', 14) ?></button>
          </form>
        <?php endif; ?>
      </article>
    <?php endforeach; if (!$lista): ?><p class="muted">Nenhum recurso cadastrado.</p><?php endif; ?>
  </section>
</div>
