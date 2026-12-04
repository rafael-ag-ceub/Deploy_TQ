<div class="login-wrap">
  <div class="login-hero">
    <div class="brand-mark big">AAG</div>
    <h1>SGCP</h1>
    <p>Sistema de Gestão de Concursos Públicos</p>
    <ul class="hero-points">
      <li>Cadastro de concursos, provas e candidatos</li>
      <li>Correção, eliminação e classificação com desempate</li>
      <li>Documentos e resultados no site do candidato</li>
    </ul>
    <a class="hero-link" href="<?= url('site/index') ?>">Ir ao site do candidato <?= icone('arrow', 16) ?></a>
  </div>
  <div class="login-card">
    <h2>Entrar no módulo administrativo</h2>
    <p class="muted small">UC01 · Efetuar Login</p>
    <form method="post" action="<?= url('auth/entrar') ?>" class="stack">
      <label>Login<input name="login" placeholder="ex.: supervisor.teste" autocomplete="username" autofocus></label>
      <label>Senha<input type="password" name="senha" placeholder="Sup@2026" autocomplete="current-password"></label>
      <button class="btn btn-block">Entrar</button>
      <div class="divider"><span>ou entre direto como</span></div>
      <div class="perfil-cards">
        <?php foreach ($usuarios as $x): ?>
          <button class="perfil-card" name="atalho" value="<?= e($x['login']) ?>" type="submit">
            <strong><?= e(perfilNome($x['perfil'])) ?></strong>
            <small><?= e($x['login']) ?></small>
          </button>
        <?php endforeach; ?>
      </div>
      <p class="muted small center"><?= Config::rigido() ? 'Regras rígidas: login e senha são conferidos.' : 'Modo livre: qualquer login entra. Senha de teste: Sup@2026' ?></p>
    </form>
  </div>
</div>
