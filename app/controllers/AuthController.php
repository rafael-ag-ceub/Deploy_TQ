<?php
/** UC01 - Efetuar Login */
class AuthController extends Controller
{
    protected $layout = 'bare';
    protected $publico = true;

    function login()
    {
        if (Auth::check()) $this->redirect('dashboard/index');
        $this->render('auth/login', ['titulo' => 'Entrar', 'usuarios' => Usuario::all()]);
    }

    function entrar()
    {
        $login = post('login');
        $senha = post('senha');
        $atalho = post('atalho');
        if ($atalho) { $login = $atalho; $senha = 'Sup@2026'; }

        if ($login === '' || $senha === '') {
            Flash::add('warning', 'Informe o login e a senha.');
            if (Config::rigido()) $this->redirect('auth/login');
        }
        $u = Usuario::porLogin($login);
        if ($u && $senha !== '' && $u['senha'] !== $senha) {
            Flash::add('warning', 'Login ou senha inválidos.');
            if (Config::rigido()) $this->redirect('auth/login');
        }
        if (!$u && Config::rigido()) {
            Flash::add('danger', 'Login ou senha inválidos.');
            $this->redirect('auth/login');
        }
        // Modo livre: qualquer credencial entra (perfil escolhido ou Supervisor)
        $perfil = $u['perfil'] ?? (post('perfil') ?: 'supervisor');
        $nome = $u['nome'] ?? ($login ?: perfilNome($perfil));
        Auth::login($login ?: 'visitante', $nome, $perfil);
        Flash::add('success', 'Bem-vindo, ' . perfilNome($perfil) . '.');
        $this->redirect('dashboard/index');
    }

    function sair()
    {
        Auth::logout();
        $this->redirect('auth/login');
    }

    function perfil()
    {
        if (Auth::check() && in_array(post('perfil'), ['selecao', 'resultados', 'supervisor'], true)) {
            Auth::setPerfil(post('perfil'));
            Flash::add('info', 'Perfil alterado para ' . perfilNome(post('perfil')) . '.');
        }
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('dashboard/index')));
    }
}
