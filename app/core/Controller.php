<?php
abstract class Controller
{
    protected $layout = 'admin';
    protected $publico = false;         // true = não exige login (site do candidato)
    protected $avisoPerfil = '';

    function __construct()
    {
        if (!$this->publico && !Auth::check()) {
            $this->redirect('auth/login');
        }
    }

    protected function render($view, $data = [])
    {
        $data['avisoPerfil'] = $this->avisoPerfil;
        View::show($view, $data, $this->layout);
    }

    protected function redirect($route, $params = [])
    {
        header('Location: ' . url($route, $params));
        exit;
    }

    protected function voltar($padrao = 'dashboard/index', $params = [])
    {
        $this->redirect($padrao, $params);
    }

    protected function isPost() { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

    protected function json($data)
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Regras do documento. No MODO LIVRE viram avisos e o fluxo segue;
     * no MODO RÍGIDO bloqueiam. Retorna true se pode prosseguir.
     */
    protected function avisos(array $problemas)
    {
        foreach ($problemas as $m) Flash::add('warning', $m);
        return !$problemas || !Config::rigido();
    }

    /** Telas exclusivas do Supervisor de Seleção (RF001) */
    protected function exigirSupervisor()
    {
        if (Auth::perfil() === 'supervisor') return;
        $this->avisoPerfil = 'Acesso restrito ao Supervisor de Seleção.';
        if (Config::rigido()) {
            Flash::add('danger', 'Acesso restrito ao Supervisor de Seleção.');
            $this->redirect('dashboard/index');
        }
    }
}
