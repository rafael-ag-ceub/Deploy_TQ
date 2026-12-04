<?php
/** UC09 / UC10 - Site do Candidato (público, somente consulta) */
class SiteController extends Controller
{
    protected $layout = 'site';
    protected $publico = true;

    function index()
    {
        $this->render('site/index', ['titulo' => 'Portal do Candidato', 'lista' => Concurso::all([], 'id DESC')]);
    }

    /** Regra de liberação por data. Retorna [bloqueio, aviso]. No modo livre apenas avisa. */
    private function porta($data)
    {
        if ($data && hoje() < $data) {
            if (Config::rigido()) return ['Documento disponível a partir de ' . dmy($data) . '.', ''];
            return ['', 'Modo livre: este documento só seria liberado em ' . dmy($data) . ' (data do sistema: ' . dmy(hoje()) . ').'];
        }
        return ['', ''];
    }

    function concurso()
    {
        $c = $this->concursoAtual();
        $cargos = Cargo::doConcurso($c['id']);
        $docs = [
            ['lista', 'Candidatos × locais de prova', 'Em qual sala você fará a prova', Concurso::liberaDocumentos($c), 'map'],
            ['vagas', 'Relação candidato/vaga', 'Concorrência por localidade', Concurso::liberaDocumentos($c), 'users'],
            ['cartao', 'Cartão de confirmação', 'Informe CPF e inscrição', Concurso::liberaDocumentos($c), 'card'],
            ['gabarito', 'Gabarito oficial', 'Respostas corretas das provas objetivas', Concurso::liberaGabarito($c), 'check'],
            ['parcial', 'Resultado parcial', 'Notas por prova, sem classificação', null, 'list'],
            ['final', 'Resultado final', 'Classificação por cargo e localidade', null, 'trophy'],
        ];
        $this->render('site/concurso', ['titulo' => 'Edital ' . $c['edital'], 'c' => $c, 'cargos' => $cargos, 'docs' => $docs]);
    }

    private function concursoAtual()
    {
        $c = Concurso::find(get('id')) ?: Concurso::ativo();
        if (!$c) $this->redirect('site/index');
        return $c;
    }

    function lista()
    {
        $c = $this->concursoAtual();
        [$bloq, $aviso] = $this->porta(Concurso::liberaDocumentos($c));
        $grupos = []; $temLocais = false;
        if (!$bloq) {
            foreach (Cargo::doConcurso($c['id']) as $cg) foreach (Prova::doCargo($cg['id']) as $p) {
                $locais = LocalProva::all(['prova_id' => $p['id']], 'sala');
                if (!$locais) continue;
                $temLocais = true;
                $g = ['prova' => $p, 'cargo' => $cg, 'locais' => []];
                foreach ($locais as $l) {
                    $l['cands'] = [];
                    foreach (Alocacao::all(['local_id' => $l['id']]) as $a) { $x = Candidato::find($a['candidato_id']); if ($x) $l['cands'][] = $x; }
                    usort($l['cands'], function ($a, $b) { return strcasecmp($a['nome'], $b['nome']); });
                    $g['locais'][] = $l;
                }
                $grupos[] = $g;
            }
        }
        $msg = $bloq ?: (!$temLocais ? 'Lista de locais de prova ainda não disponível.' : '');
        $this->render('site/documento', ['titulo' => 'Candidatos × locais de prova', 'tipo' => 'lista', 'c' => $c, 'msg' => $msg, 'aviso' => $aviso, 'grupos' => $grupos]);
    }

    function vagas()
    {
        $c = $this->concursoAtual();
        [$bloq, $aviso] = $this->porta(Concurso::liberaDocumentos($c));
        $linhas = [];
        if (!$bloq) foreach (Cargo::doConcurso($c['id']) as $cg) foreach (Localidade::doCargo($cg['id']) as $l) {
            $insc = Candidato::count(['localidade_id' => $l['id']]);
            $linhas[] = ['cargo' => $cg['nome'], 'loc' => $l, 'inscritos' => $insc, 'pcd' => Candidato::count(['localidade_id' => $l['id'], 'pcd' => 1]),
                         'relacao' => (int)$l['vagas'] > 0 ? $insc / $l['vagas'] : 0];
        }
        $this->render('site/documento', ['titulo' => 'Relação candidato/vaga', 'tipo' => 'vagas', 'c' => $c, 'msg' => $bloq, 'aviso' => $aviso, 'linhas' => $linhas]);
    }

    function cartao()
    {
        $c = $this->concursoAtual();
        [$bloq, $aviso] = $this->porta(Concurso::liberaDocumentos($c));
        $cpf = get('cpf'); $insc = get('insc'); $cand = null; $msg = $bloq; $provas = [];
        if (!$bloq && ($cpf !== '' || $insc !== '')) {
            $cand = Candidato::porInscricao($c['id'], $insc);
            if (!$cand || preg_replace('/\D/', '', $cand['cpf']) !== preg_replace('/\D/', '', $cpf)) { $cand = null; $msg = 'Inscrição não encontrada para o CPF informado.'; }
            else foreach (Prova::doCargo($cand['cargo_id']) as $p) {
                $a = Alocacao::first(['prova_id' => $p['id'], 'candidato_id' => $cand['id']]);
                $provas[] = ['prova' => $p, 'local' => $a ? LocalProva::find($a['local_id']) : null];
            }
        }
        $this->render('site/documento', ['titulo' => 'Cartão de confirmação', 'tipo' => 'cartao', 'c' => $c, 'msg' => $msg, 'aviso' => $aviso, 'cand' => $cand,
            'provas' => $provas, 'cpf' => $cpf, 'insc' => $insc, 'bloqueado' => (bool)$bloq,
            'cargo' => $cand ? Cargo::find($cand['cargo_id']) : null, 'loc' => $cand ? Localidade::find($cand['localidade_id']) : null]);
    }

    function gabarito()
    {
        $c = $this->concursoAtual();
        [$bloq, $aviso] = $this->porta(Concurso::liberaGabarito($c));
        $itens = [];
        if (!$bloq) foreach (Cargo::doConcurso($c['id']) as $cg) foreach (Prova::doCargo($cg['id']) as $p) {
            if ($p['tipo'] !== 'objetiva') continue;
            $itens[] = ['prova' => $p, 'cargo' => $cg, 'mapa' => GabaritoOficial::mapa($p['id'])];
        }
        $this->render('site/documento', ['titulo' => 'Gabarito oficial', 'tipo' => 'gabarito', 'c' => $c, 'msg' => $bloq, 'aviso' => $aviso, 'itens' => $itens]);
    }

    function parcial()
    {
        $c = $this->concursoAtual();
        $grupos = [];
        foreach (Cargo::doConcurso($c['id']) as $cg) {
            $rows = Resultado::all(['cargo_id' => $cg['id']]);
            foreach ($rows as &$r) { $r['cand'] = Candidato::find($r['candidato_id']); $r['det'] = json_decode($r['detalhes'], true) ?: []; }
            usort($rows, function ($a, $b) { return strcmp($a['cand']['inscricao'] ?? '', $b['cand']['inscricao'] ?? ''); });   // ordem de inscrição, sem classificação
            $grupos[] = ['cargo' => $cg, 'rows' => $rows, 'provas' => Prova::doCargo($cg['id'])];
        }
        $vazio = !array_filter($grupos, function ($g) { return $g['rows']; });
        $this->render('site/documento', ['titulo' => 'Resultado parcial', 'tipo' => 'parcial', 'c' => $c, 'aviso' => '', 'grupos' => $grupos,
            'msg' => $vazio ? 'Resultado ainda não divulgado.' : '']);
    }

    function final()
    {
        $c = $this->concursoAtual();
        $cargos = Cargo::doConcurso($c['id']);
        $cargoId = (int)get('cargo') ?: (int)($cargos[0]['id'] ?? 0);
        $locs = $cargoId ? Localidade::doCargo($cargoId) : [];
        $locId = (int)get('loc');
        $class = $cargoId ? Resultado::classificacao($cargoId, $locId ?: null) : [];
        $elim = $cargoId ? Resultado::eliminados($cargoId, $locId ?: null) : [];
        $emAnalise = Recurso::count(['situacao' => 'Em análise']);
        $msg = ''; $aviso = '';
        if (!$class && !$elim) $msg = 'Resultado ainda não divulgado.';
        elseif ($emAnalise) {
            if (Config::rigido()) { $msg = 'Resultado ainda não divulgado.'; $class = []; $elim = []; }
            else $aviso = "Modo livre: há $emAnalise recurso(s) em análise — o resultado final só seria divulgado após o julgamento.";
        }
        $this->render('site/documento', ['titulo' => 'Resultado final', 'tipo' => 'final', 'c' => $c, 'msg' => $msg, 'aviso' => $aviso, 'cargos' => $cargos,
            'cargoId' => $cargoId, 'locs' => $locs, 'locId' => $locId, 'class' => $class, 'elim' => $elim, 'provas' => $cargoId ? Prova::doCargo($cargoId) : []]);
    }
}
