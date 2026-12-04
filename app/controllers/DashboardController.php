<?php
class DashboardController extends Controller
{
    function index()
    {
        $c = Concurso::ativo();
        $cargos = $c ? Cargo::doConcurso($c['id']) : [];
        $cargoIds = array_column($cargos, 'id');
        $provas = $cargoIds ? Prova::all(['cargo_id' => $cargoIds], 'data_prova') : [];

        $stats = [
            'candidatos' => $c ? Candidato::count(['concurso_id' => $c['id']]) : 0,
            'vagas' => array_sum(array_map(function ($l) { return (int)$l['vagas']; }, $cargoIds ? Localidade::all(['cargo_id' => $cargoIds]) : [])),
            'provas' => count($provas),
            'recursos' => Recurso::count(['situacao' => 'Em análise']),
            'corrigidos' => $cargoIds ? Resultado::count(['cargo_id' => $cargoIds]) : 0,
        ];

        // Linha do tempo do concurso (relativa à data do sistema)
        $marcos = [];
        if ($c) {
            $marcos[] = ['Publicação do edital', $c['data_publicacao'], 'edital'];
            $marcos[] = ['Início das inscrições', $c['inscricao_inicio'], 'inscricao'];
            $marcos[] = ['Término das inscrições', $c['inscricao_fim'], 'inscricao'];
            $marcos[] = ['Limite para cadastrar candidatos (+5 dias)', Concurso::limiteCadastro($c), 'regra'];
            $marcos[] = ['Documentos liberados no site (+7 dias)', Concurso::liberaDocumentos($c), 'regra'];
            foreach ($provas as $p) $marcos[] = ['Prova ' . $p['codigo'] . ' — ' . $p['area'], $p['data_prova'], 'prova'];
            $marcos[] = ['Gabarito oficial no site (+1 dia)', Concurso::liberaGabarito($c), 'regra'];
        }
        $marcos = array_values(array_filter($marcos, function ($m) { return !empty($m[1]); }));
        usort($marcos, function ($a, $b) { return strcmp($a[1], $b[1]); });

        $this->render('dashboard/index', compact('c', 'cargos', 'stats', 'marcos') + ['titulo' => 'Painel']);
    }
}
