<?php
/** Painel dos 56 casos de teste do TCD (acompanhamento da execução) */
class TesteController extends Controller
{
    function index()
    {
        $uc = get('uc');
        $todos = CasoTeste::all([], 'id');
        $lista = $uc ? array_values(array_filter($todos, function ($c) use ($uc) { return $c['uc'] === $uc; })) : $todos;
        $por = [];
        foreach ($todos as $c) { $por[$c['uc']] = $por[$c['uc']] ?? ['total' => 0, 'passou' => 0, 'falhou' => 0]; $por[$c['uc']]['total']++; if (isset($por[$c['uc']][$c['status']])) $por[$c['uc']][$c['status']]++; }
        $this->render('teste/index', ['titulo' => 'Casos de teste', 'lista' => $lista, 'uc' => $uc, 'resumo' => CasoTeste::resumo(), 'por' => $por]);
    }

    function status()
    {
        $id = (int)post('id'); $st = post('status');
        if (in_array($st, ['pendente', 'passou', 'falhou'], true)) CasoTeste::update($id, ['status' => $st, 'obs' => post('obs')]);
        $this->json(['ok' => true, 'resumo' => CasoTeste::resumo()]);
    }
}
