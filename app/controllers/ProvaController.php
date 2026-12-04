<?php
/** UC03 - Manter Provas, Questões e Critérios de Desempate */
class ProvaController extends Controller
{
    function index()
    {
        $cargos = [];
        foreach (Concurso::all([], 'id DESC') as $c) foreach (Cargo::doConcurso($c['id']) as $cg) { $cg['concurso'] = $c; $cargos[] = $cg; }
        $cargoId = (int)get('cargo') ?: (int)($cargos[0]['id'] ?? 0);
        $provas = $cargoId ? Prova::doCargo($cargoId) : [];
        $edit = get('edit') ? Prova::find(get('edit')) : null;
        $desempate = $provas;
        usort($desempate, function ($a, $b) {
            $x = $a['ordem_desempate'] ?? 999; $y = $b['ordem_desempate'] ?? 999;
            return ($x ?: 999) <=> ($y ?: 999);
        });
        $this->render('prova/index', ['titulo' => 'Provas e desempate', 'cargos' => $cargos, 'cargoId' => $cargoId, 'provas' => $provas,
                                      'edit' => $edit, 'desempate' => $desempate, 'proximo' => $cargoId ? Prova::proximoCodigo($cargoId) : 'P1']);
    }

    function salvar()
    {
        $id = (int)post('id');
        $cargoId = (int)post('cargo_id');
        $tipo = post('tipo', 'objetiva');
        $d = ['cargo_id' => $cargoId, 'codigo' => post('codigo') ?: Prova::proximoCodigo($cargoId), 'tipo' => $tipo, 'area' => post('area'),
              'q_ini' => $tipo === 'pratica' ? null : post('q_ini'), 'q_fim' => $tipo === 'pratica' ? null : post('q_fim'),
              'pontos_questao' => $tipo === 'objetiva' ? post('pontos_questao', 1) : null, 'peso' => post('peso', 1), 'carater' => post('carater', 'eliminatoria'),
              'data_prova' => post('data_prova'), 'pct_min' => post('pct_min', 0)];
        $prob = [];
        if ($d['area'] === '') $prob[] = 'Campo obrigatório não informado: Área de conhecimento.';
        if ($d['data_prova'] === '') $prob[] = 'Campo obrigatório não informado: Data de realização.';
        if ($tipo !== 'pratica' && $d['q_ini'] !== '' && $d['q_fim'] !== '' && (int)$d['q_fim'] < (int)$d['q_ini']) $prob[] = 'Número final da questão deve ser maior ou igual ao número inicial.';
        if ($d['pct_min'] !== '' && ((float)$d['pct_min'] < 0 || (float)$d['pct_min'] > 100)) $prob[] = 'Percentual mínimo deve estar entre 0 e 100.';
        if (!$this->avisos($prob)) $this->redirect('prova/index', ['cargo' => $cargoId] + ($id ? ['edit' => $id] : []));

        if ($id) Prova::update($id, $d); else Prova::create($d);
        Flash::add('success', 'Prova cadastrada com sucesso.');
        $this->redirect('prova/index', ['cargo' => $cargoId]);
    }

    function excluir()
    {
        Prova::remover((int)post('id'));
        Flash::add('success', 'Prova excluída.');
        $this->redirect('prova/index', ['cargo' => (int)post('cargo_id')]);
    }

    /** Ordem das provas usadas como critério de desempate (o último critério é sempre o candidato mais idoso) */
    function desempate()
    {
        $cargoId = (int)post('cargo_id');
        $ordem = array_values((array)post('ordem', []));
        foreach (Prova::doCargo($cargoId) as $p) {
            $pos = array_search((string)$p['id'], array_map('strval', $ordem), true);
            Prova::update($p['id'], ['ordem_desempate' => $pos === false ? null : $pos + 1]);
        }
        Flash::add('success', 'Critérios de desempate gravados com sucesso. O critério final “Candidato mais idoso” foi acrescentado automaticamente.');
        $this->redirect('prova/index', ['cargo' => $cargoId]);
    }
}
