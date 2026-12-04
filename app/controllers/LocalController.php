<?php
/** UC05 - Cadastrar Locais de Prova e Alocar Candidatos */
class LocalController extends Controller
{
    static function provasDisponiveis()
    {
        $out = [];
        foreach (Concurso::all([], 'id DESC') as $c) foreach (Cargo::doConcurso($c['id']) as $cg) foreach (Prova::doCargo($cg['id']) as $p) {
            $p['cargo'] = $cg; $p['concurso'] = $c; $out[] = $p;
        }
        return $out;
    }

    function index()
    {
        $provas = self::provasDisponiveis();
        $provaId = (int)get('prova') ?: (int)($provas[0]['id'] ?? 0);
        $prova = Prova::find($provaId);
        $locais = $prova ? LocalProva::all(['prova_id' => $provaId], 'sala') : [];
        $capacidade = 0; $alocados = 0;
        foreach ($locais as &$l) {
            $l['ocupacao'] = LocalProva::ocupacao($l['id']);
            $capacidade += (int)$l['capacidade']; $alocados += $l['ocupacao'];
        }
        $localidades = $prova ? Localidade::doCargo($prova['cargo_id']) : [];
        $inscritos = $prova ? Candidato::count(['cargo_id' => $prova['cargo_id']]) : 0;
        $edit = get('edit') ? LocalProva::find(get('edit')) : null;

        $alocs = [];
        if ($prova) foreach (Alocacao::all(['prova_id' => $provaId]) as $a) {
            $c = Candidato::find($a['candidato_id']);
            if ($c) $alocs[$a['local_id']][] = $c;
        }
        $this->render('local/index', ['titulo' => 'Locais de prova', 'provas' => $provas, 'prova' => $prova, 'locais' => $locais, 'localidades' => $localidades,
            'capacidade' => $capacidade, 'alocados' => $alocados, 'inscritos' => $inscritos, 'edit' => $edit, 'alocs' => $alocs]);
    }

    function salvar()
    {
        $id = (int)post('id'); $provaId = (int)post('prova_id');
        $d = ['prova_id' => $provaId, 'localidade_id' => post('localidade_id'), 'local_nome' => post('local_nome'), 'endereco' => post('endereco'),
              'sala' => post('sala'), 'capacidade' => post('capacidade', 40), 'horario' => str_replace('T', ' ', post('horario'))];
        $prob = [];
        foreach (['local_nome' => 'Local', 'endereco' => 'Endereço', 'sala' => 'Sala', 'horario' => 'Horário'] as $k => $n) if ($d[$k] === '') $prob[] = "Campo obrigatório não informado: $n.";
        if (!$this->avisos($prob)) $this->redirect('local/index', ['prova' => $provaId]);
        if ($id) LocalProva::update($id, $d); else LocalProva::create($d);
        Flash::add('success', 'Local de prova cadastrado com sucesso.');
        $this->redirect('local/index', ['prova' => $provaId]);
    }

    function excluir() { LocalProva::remover((int)post('id')); Flash::add('success', 'Local excluído.'); $this->redirect('local/index', ['prova' => (int)post('prova_id')]); }

    function alocar()
    {
        $provaId = (int)post('prova_id');
        $r = Alocacao::alocar($provaId);
        if ($r['sem_local'] > 0) Flash::add('warning', 'Capacidade insuficiente: ' . $r['sem_local'] . ' candidatos sem local.');
        if ($r['alocados'] > 0 || $r['sem_local'] == 0) Flash::add('success', 'Candidatos alocados com sucesso. (' . $r['alocados'] . ' alocados)');
        $this->redirect('local/index', ['prova' => $provaId]);
    }
}
