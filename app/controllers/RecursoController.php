<?php
/** UC08 - Cadastrar e Julgar Recurso */
class RecursoController extends Controller
{
    function index()
    {
        $lista = [];
        foreach (Recurso::all([], 'id DESC') as $r) {
            $r['cand'] = Candidato::find($r['candidato_id']); $r['prova'] = Prova::find($r['prova_id']);
            $lista[] = $r;
        }
        $this->render('recurso/index', ['titulo' => 'Recursos', 'lista' => $lista, 'provas' => LocalController::provasDisponiveis()]);
    }

    function salvar()
    {
        $prova = Prova::find((int)post('prova_id'));
        $cg = $prova ? Cargo::find($prova['cargo_id']) : null;
        $cand = $cg ? Candidato::porInscricao($cg['concurso_id'], post('inscricao')) : null;
        if (!$cand) { Flash::add('warning', 'Inscrição não encontrada.'); $this->redirect('recurso/index'); }
        $q = (int)post('questao');
        $prob = [];
        if ($q < (int)$prova['q_ini'] || $q > (int)$prova['q_fim']) $prob[] = 'Questão não pertence à prova informada.';
        if (!$this->avisos($prob)) $this->redirect('recurso/index');
        Recurso::create(['candidato_id' => $cand['id'], 'prova_id' => $prova['id'], 'questao' => $q, 'situacao' => 'Em análise', 'criado_em' => date('Y-m-d H:i:s')]);
        Flash::add('success', 'Recurso cadastrado com sucesso.');
        $this->redirect('recurso/index');
    }

    /** Resultado da análise da equipe técnica: exclusivo do Supervisor */
    function julgar()
    {
        $this->exigirSupervisor();
        $msg = Recurso::julgar((int)post('id'), post('resultado', 'indeferido'), post('nova_alternativa'));
        Flash::add('success', $msg);
        $this->redirect('recurso/index');
    }

    function excluir() { Recurso::destroy((int)post('id')); Flash::add('success', 'Recurso removido.'); $this->redirect('recurso/index'); }
}
