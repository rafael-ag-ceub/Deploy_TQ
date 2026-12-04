<?php
/** UC11 - Visualizar Relatório Financeiro (Supervisor + bancos conveniados simulados) */
class FinanceiroController extends Controller
{
    function index()
    {
        $this->exigirSupervisor();
        $c = Concurso::ativo();
        $ini = get('ini', $c['inscricao_inicio'] ?? ''); $fim = get('fim', $c['inscricao_fim'] ?? ''); $banco = get('banco');
        $gerar = get('gerar') !== '';
        $erro = ''; $linhas = [];
        if ($c && $gerar) {
            $fora = $_SESSION['banco_fora'] ?? '';
            if ($fora && (!$banco || $banco === $fora)) {
                $erro = "Dados do banco $fora indisponíveis. Tente novamente mais tarde.";   // E2
            } else {
                $linhas = Pagamento::totais($c['id'], $ini, $fim, $banco);
            }
        }
        $this->render('financeiro/index', ['titulo' => 'Relatório financeiro', 'c' => $c, 'ini' => $ini, 'fim' => $fim, 'banco' => $banco, 'gerar' => $gerar,
            'erro' => $erro, 'linhas' => $linhas, 'bancos' => $c ? Pagamento::bancos($c['id']) : [], 'fora' => $_SESSION['banco_fora'] ?? '',
            'lotes' => $c ? Pagamento::all(['concurso_id' => $c['id']], 'data_pagamento') : []]);
    }

    /** Simula o retorno dos bancos conveniados (RNF009: sem digitação manual no relatório) */
    function lancar()
    {
        $c = Concurso::ativo();
        if ($c) {
            Pagamento::create(['concurso_id' => $c['id'], 'banco' => post('banco'), 'data_pagamento' => post('data_pagamento'),
                'quantidade' => post('quantidade'), 'valor_unitario' => post('valor_unitario', $c['taxa'])]);
            Flash::add('success', 'Lote de pagamentos recebido do banco.');
        }
        $this->redirect('financeiro/index', ['gerar' => 1]);
    }

    function simular()
    {
        $_SESSION['banco_fora'] = post('banco_fora');
        Flash::add('info', $_SESSION['banco_fora'] ? 'Simulação: ' . $_SESSION['banco_fora'] . ' fora do ar.' : 'Todos os bancos estão online.');
        $this->redirect('financeiro/index', ['gerar' => 1]);
    }
}
