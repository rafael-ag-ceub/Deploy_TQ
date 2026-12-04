<div class="page-head">
  <div><h2>Candidatos</h2><p class="muted">UC04 · <?= $c ? 'Edital ' . e($c['edital']) . ' — ' . e($c['empresa']) : 'Nenhum concurso ativo' ?></p></div>
  <a class="btn" href="<?= url('candidato/novo') ?>"><?= icone('plus', 16) ?> Novo candidato</a>
</div>
<form method="get" action="<?= BASE_URL ?>/index.php" class="searchbar">
  <input type="hidden" name="r" value="candidato/index">
  <?= icone('search', 18) ?><input name="q" value="<?= e($q) ?>" placeholder="Buscar por nome, CPF ou nº de inscrição…">
  <button class="btn btn-sm">Buscar</button>
  <?php if ($q): ?><a class="btn btn-sm btn-ghost" href="<?= url('candidato/index') ?>">Limpar</a><?php endif; ?>
</form>
<div class="card table-wrap">
  <table class="table">
    <thead><tr><th>Inscrição</th><th>Nome</th><th>CPF</th><th>Cargo / Localidade</th><th>Nascimento</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($lista as $x): ?>
      <tr>
        <td><code><?= e($x['inscricao']) ?></code></td>
        <td><b><?= e($x['nome']) ?></b> <?php if ($x['pcd']): ?><span class="badge badge-info" title="<?= e($x['deficiencia']) ?>">PcD</span><?php endif; ?></td>
        <td><?= e($x['cpf']) ?></td>
        <td><?= e($cg[$x['cargo_id']] ?? '—') ?> · <?= e($loc[$x['localidade_id']] ?? '—') ?></td>
        <td><?= dmy($x['nascimento']) ?></td>
        <td class="actions">
          <a class="icon-btn" title="Editar" href="<?= url('candidato/editar', ['id' => $x['id']]) ?>"><?= icone('edit', 16) ?></a>
          <form method="post" action="<?= url('candidato/excluir') ?>" data-confirm="Excluir <?= e($x['nome']) ?>?"><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="icon-btn danger"><?= icone('trash', 16) ?></button></form>
        </td>
      </tr>
    <?php endforeach; if (!$lista): ?><tr><td colspan="6" class="empty-cell">Nenhum candidato encontrado.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<p class="muted small"><?= count($lista) ?> candidato(s).</p>
