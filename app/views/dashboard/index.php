<?php if (!$c): ?>
  <div class="empty card"><h2>Nenhum concurso cadastrado</h2><p class="muted">Comece cadastrando o concurso fornecido pela empresa-objeto.</p><a class="btn" href="<?= url('concurso/novo') ?>">Cadastrar concurso</a></div>
<?php else: ?>
<section class="hero-card">
  <div>
    <span class="eyebrow">Concurso ativo · Edital nº <?= e($c['edital']) ?></span>
    <h2><?= e($c['empresa']) ?></h2>
    <p>Inscrições de <strong><?= dmy($c['inscricao_inicio']) ?></strong> a <strong><?= dmy($c['inscricao_fim']) ?></strong> · taxa de <strong><?= money($c['taxa']) ?></strong> · mínimo do conjunto de provas: <strong><?= num($c['pct_conjunto'], 0) ?>%</strong></p>
    <div class="chip-row">
      <?php foreach ($cargos as $cg): ?><span class="chip"><?= e($cg['nome']) ?></span><?php endforeach; ?>
    </div>
  </div>
  <div class="hero-actions">
    <a class="btn btn-light" href="<?= url('concurso/ver', ['id' => $c['id']]) ?>">Ver concurso</a>
    <a class="btn btn-ghost" href="<?= url('site/concurso', ['id' => $c['id']]) ?>" target="_blank">Ver no site</a>
  </div>
</section>

<section class="stats">
  <div class="stat"><span class="stat-ic"><?= icone('users', 22) ?></span><div><b data-count="<?= (int)$stats['candidatos'] ?>"><?= (int)$stats['candidatos'] ?></b><small>Candidatos inscritos</small></div></div>
  <div class="stat"><span class="stat-ic"><?= icone('flag', 22) ?></span><div><b data-count="<?= (int)$stats['vagas'] ?>"><?= (int)$stats['vagas'] ?></b><small>Vagas ofertadas</small></div></div>
  <div class="stat"><span class="stat-ic"><?= icone('clip', 22) ?></span><div><b data-count="<?= (int)$stats['provas'] ?>"><?= (int)$stats['provas'] ?></b><small>Provas cadastradas</small></div></div>
  <div class="stat"><span class="stat-ic"><?= icone('trophy', 22) ?></span><div><b data-count="<?= (int)$stats['corrigidos'] ?>"><?= (int)$stats['corrigidos'] ?></b><small>Candidatos corrigidos</small></div></div>
  <div class="stat <?= $stats['recursos'] ? 'stat-alert' : '' ?>"><span class="stat-ic"><?= icone('alert', 22) ?></span><div><b data-count="<?= (int)$stats['recursos'] ?>"><?= (int)$stats['recursos'] ?></b><small>Recursos em análise</small></div></div>
</section>

<div class="grid-2">
  <section class="card">
    <h3>Linha do tempo do concurso</h3>
    <p class="muted small">Relativa à data do sistema: <strong><?= dmy(hoje()) ?></strong>. Mude a data no topo para simular os prazos.</p>
    <ol class="timeline">
      <?php foreach ($marcos as [$rot, $data, $tipo]):
        $st = $data < hoje() ? 'past' : ($data === hoje() ? 'now' : 'future'); ?>
        <li class="tl-<?= $st ?> tl-<?= e($tipo) ?>"><time><?= dmy($data) ?></time><span><?= e($rot) ?></span></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="card">
    <h3>Mapa dos casos de uso</h3>
    <p class="muted small">Cada caso de uso do Artefato 02 tem uma tela correspondente.</p>
    <div class="uc-grid">
      <?php foreach ([
        ['UC01', 'Efetuar login', 'auth/login', 'Todos'], ['UC02', 'Concurso, cargos e localidades', 'concurso/index', 'Seleção'],
        ['UC03', 'Provas, questões e desempate', 'prova/index', 'Seleção'], ['UC04', 'Cadastrar candidato', 'candidato/index', 'Seleção'],
        ['UC05', 'Locais de prova e alocação', 'local/index', 'Seleção'], ['UC06', 'Ausências e gabaritos', 'aplicacao/index', 'Resultados'],
        ['UC07', 'Gabarito oficial e correção', 'correcao/index', 'Supervisor'], ['UC08', 'Cadastrar e julgar recurso', 'recurso/index', 'Resultados/Sup.'],
        ['UC09', 'Documentos no site', 'site/concurso', 'Candidato'], ['UC10', 'Resultados no site', 'site/final', 'Candidato'],
        ['UC11', 'Relatório financeiro', 'financeiro/index', 'Supervisor']] as [$uc, $nome, $rota, $ator]): ?>
        <a class="uc" href="<?= url($rota) ?>" <?= strpos($rota, 'site/') === 0 ? 'target="_blank"' : '' ?>><b><?= $uc ?></b><span><?= e($nome) ?></span><small><?= e($ator) ?></small></a>
      <?php endforeach; ?>
    </div>
  </section>
</div>
<?php endif; ?>
