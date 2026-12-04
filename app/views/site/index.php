<section class="site-hero">
  <span class="eyebrow">Portal do Candidato</span>
  <h1>Acompanhe o seu concurso</h1>
  <p>Consulte locais de prova, cartão de confirmação, gabarito oficial e resultados dos concursos organizados pela AAG Seleções.</p>
</section>
<div class="site-grid">
  <?php foreach ($lista as $c): $cargos = Cargo::doConcurso($c['id']); ?>
    <a class="concurso-card" href="<?= url('site/concurso', ['id' => $c['id']]) ?>">
      <span class="eyebrow">Edital nº <?= e($c['edital']) ?></span>
      <h3><?= e($c['empresa']) ?></h3>
      <p class="muted">Inscrições de <?= dmy($c['inscricao_inicio']) ?> a <?= dmy($c['inscricao_fim']) ?></p>
      <div class="chip-row"><?php foreach ($cargos as $cg): ?><span class="chip"><?= e($cg['nome']) ?></span><?php endforeach; ?></div>
      <span class="go">Acessar <?= icone('arrow', 16) ?></span>
    </a>
  <?php endforeach; if (!$lista): ?><p class="muted">Nenhum concurso publicado.</p><?php endif; ?>
</div>
