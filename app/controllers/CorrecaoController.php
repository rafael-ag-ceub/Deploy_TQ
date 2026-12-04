<?php
/** UC07 - Cadastrar Gabarito Oficial e Corrigir Provas (exclusivo do Supervisor de Seleção) */
class CorrecaoController extends Controller
{
    function index()
    {
        $this->exigirSupervisor();
        $provas = LocalController::provasDisponiveis();
        $provaId = (int)get('prova') ?: (int)($provas[0]['id'] ?? 0);
        $prova = Prova::find($provaId);
        $cargoId = $prova ? (int)$prova['cargo_id'] : 0;

        $candidatos = []; $notas = [];
        if ($prova && $prova['tipo'] !== 'objetiva') {
            foreach (Candidato::all(['cargo_id' => $cargoId], 'inscricao') as $c) {
                $a = Aplicacao::get($provaId, $c['id']);
                if ($a && $a['situacao'] === 'ausente') continue;
                $candidatos[] = $c; $notas[$c['id']] = Nota::valor($provaId, $c['id']);
            }
        }
        $resultados = [];
        if ($cargoId) foreach (Resultado::all(['cargo_id' => $cargoId], 'nota_ponderada DESC') as $r) {
            $r['cand'] = Candidato::find($r['candidato_id']); $r['det'] = json_decode($r['detalhes'], true) ?: [];
            $resultados[] = $r;
        }
        $this->render('correcao/index', ['titulo' => 'Gabarito oficial e correção', 'provas' => $provas, 'prova' => $prova, 'candidatos' => $candidatos,
            'notas' => $notas, 'resultados' => $resultados, 'provasCargo' => $cargoId ? Prova::doCargo($cargoId) : [],
            'texto' => ($prova && $prova['tipo'] === 'objetiva') ? GabaritoOficial::texto($prova) : '', 'auditoria' => array_slice(Auditoria::all([], 'id DESC'), 0, 6)]);
    }

    function gabarito()
    {
        $this->exigirSupervisor();
        $prova = Prova::find((int)post('prova_id'));
        if (!$prova) $this->redirect('correcao/index');
        $antes = GabaritoOficial::texto($prova);
        $texto = preg_replace('/[^A-Ea-e\-]/', '-', (string)post('gabarito'));
        $prob = [];
        if (strlen($texto) < Prova::nQuestoes($prova) || strpos(substr($texto, 0, Prova::nQuestoes($prova)), '-') !== false) $prob[] = 'Gabarito oficial incompleto: informe todas as questões.';
        if (!$this->avisos($prob)) $this->redirect('correcao/index', ['prova' => $prova['id']]);
        GabaritoOficial::salvarTudo($prova, $texto);
        Auditoria::log('Gabarito oficial ' . $prova['codigo'], $antes, GabaritoOficial::texto($prova));
        Flash::add('success', 'Gabarito oficial cadastrado com sucesso.');
        $this->redirect('correcao/index', ['prova' => $prova['id']]);
    }

    function notas()
    {
        $this->exigirSupervisor();
        $provaId = (int)post('prova_id');
        foreach ((array)post('nota', []) as $candId => $n) {
            if (trim($n) === '') continue;
            Nota::salvar($provaId, (int)$candId, (float)str_replace(',', '.', $n));
        }
        Flash::add('success', 'Notas registradas com sucesso.');
        $this->redirect('correcao/index', ['prova' => $provaId]);
    }

    function executar()
    {
        $this->exigirSupervisor();
        $prova = Prova::find((int)post('prova_id'));
        if (!$prova) $this->redirect('correcao/index');
        $n = Correcao::processar($prova['cargo_id']);
        Auditoria::log('Execução da correção (cargo #' . $prova['cargo_id'] . ')', '', "$n candidatos");
        Flash::add('success', "Correção concluída: $n candidatos corrigidos.");
        $this->redirect('correcao/index', ['prova' => $prova['id']]);
    }
}
