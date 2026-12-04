<div class="page-head">
  <div><h2>Concursos</h2><p class="muted">UC02 · concursos fornecidos pelas empresas-objeto</p></div>
  <a class="btn" href="<?= url('concurso/novo') ?>"><?= icone('plus', 16) ?> Novo concurso</a>
</div>
<div class="card table-wrap">
  <table class="table">
    <thead><tr><th>Edital</th><th>Empresa-objeto</th><th>Inscrições</th><th class="num">Taxa</th><th class="num">Cargos</th><th class="num">Candidatos</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($lista as $c): ?>
      <tr>
        <td><b><?= e($c['edital']) ?></b> <?php if ($ativo && $ativo['id'] == $c['id']): ?><span class="badge badge-ok">ativo</span><?php endif; ?></td>
        <td><?= e($c['empresa']) ?></td>
        <td><?= dmy($c['inscricao_inicio']) ?> – <?= dmy($c['inscricao_fim']) ?></td>
        <td class="num"><?= money($c['taxa']) ?></td>
        <td class="num"><?= (int)$c['n_cargos'] ?></td>
        <td class="num"><?= (int)$c['n_cand'] ?></td>
        <td class="actions">
          <a class="btn btn-sm btn-soft" href="<?= url('concurso/ver', ['id' => $c['id']]) ?>">Abrir</a>
          <a class="icon-btn" title="Editar" href="<?= url('concurso/editar', ['id' => $c['id']]) ?>"><?= icone('edit', 16) ?></a>
          <?php if (!$ativo || $ativo['id'] != $c['id']): ?>
            <form method="post" action="<?= url('concurso/ativar') ?>"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn btn-sm btn-ghost">Tornar ativo</button></form>
          <?php endif; ?>
          <form method="post" action="<?= url('concurso/excluir') ?>" data-confirm="Excluir este concurso e todos os dados ligados a ele?"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="icon-btn danger" title="Excluir"><?= icone('trash', 16) ?></button></form>
        </td>
      </tr>
    <?php endforeach; if (!$lista): ?><tr><td colspan="7" class="empty-cell">Nenhum concurso cadastrado.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
