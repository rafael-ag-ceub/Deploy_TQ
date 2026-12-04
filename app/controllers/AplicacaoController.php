<?php
/** UC06 - Registrar Ausências e Gabaritos dos Candidatos (Departamento de Resultados) */
class AplicacaoController extends Controller
{
    function index()
    {
        $provas = LocalController::provasDisponiveis();
        $provaId = (int)get('prova') ?: (int)($provas[0]['id'] ?? 0);
        $prova = Prova::find($provaId);
        $registros = [];
        $cand = null; $atual = null;
        if ($prova) {
            foreach (Aplicacao::all(['prova_id' => $provaId]) as $a) {
                $c = Candidato::find($a['candidato_id']);
                if ($c) $registros[] = $a + ['cand' => $c];
            }
            usort($registros, function ($a, $b) { return strcmp($a['cand']['inscricao'], $b['cand']['inscricao']); });
            if (get('insc')) {
                $cg = Cargo::find($prova['cargo_id']);
                $cand = $cg ? Candidato::porInscricao($cg['concurso_id'], get('insc')) : null;
                $atual = $cand ? Aplicacao::get($provaId, $cand['id']) : null;
            }
        }
        $esperados = $prova ? Candidato::count(['cargo_id' => $prova['cargo_id']]) : 0;
        $this->render('aplicacao/index', ['titulo' => 'Ausências e gabaritos', 'provas' => $provas, 'prova' => $prova, 'registros' => $registros,
            'cand' => $cand, 'atual' => $atual, 'esperados' => $esperados, 'insc' => get('insc')]);
    }

    function salvar()
    {
        $provaId = (int)post('prova_id');
        $prova = Prova::find($provaId);
        $volta = ['prova' => $provaId];
        $cg = $prova ? Cargo::find($prova['cargo_id']) : null;
        $cand = $cg ? Candidato::porInscricao($cg['concurso_id'], post('inscricao')) : null;
        if (!$cand) {
            Flash::add('warning', 'Inscrição não encontrada.');
            $this->redirect('aplicacao/index', $volta);
        }
        $situacao = post('situacao', 'presente');
        $texto = (string)post('respostas');
        $atual = Aplicacao::get($provaId, $cand['id']);

        if ($situacao === 'ausente') {
            if (preg_match('/[A-Ea-e]/', $texto) && !$this->avisos(['Candidato ausente nesta prova: gabarito não permitido.'])) $this->redirect('aplicacao/index', $volta);
            Aplicacao::salvar($provaId, $cand['id'], 'ausente', '');
            Flash::add('success', 'Ausência registrada com sucesso.');
            $this->redirect('aplicacao/index', $volta);
        }
        $prob = [];
        if ($atual && $atual['situacao'] === 'ausente' && preg_match('/[A-Ea-e]/', $texto)) $prob[] = 'Candidato ausente nesta prova: gabarito não permitido.';
        [$resp, $erros] = Aplicacao::normalizar($texto, $prova);
        if (!$this->avisos(array_merge($prob, $erros))) $this->redirect('aplicacao/index', $volta + ['insc' => post('inscricao')]);
        Aplicacao::salvar($provaId, $cand['id'], 'presente', $resp);
        Flash::add('success', 'Gabarito do candidato registrado com sucesso.');
        $this->redirect('aplicacao/index', $volta);
    }

    function excluir()
    {
        Aplicacao::destroy((int)post('id'));
        Flash::add('success', 'Registro removido.');
        $this->redirect('aplicacao/index', ['prova' => (int)post('prova_id')]);
    }
}
