<?php
/** Ferramentas de apoio ao teste: data do sistema ajustável e restauração da massa de dados */
class SistemaController extends Controller
{
    function data()
    {
        $d = post('preset') !== '' ? post('preset') : post('data');
        if ($d === 'real' || $d === '') { unset($_SESSION['data_sistema']); Flash::add('info', 'Data do sistema: hoje (' . dmy(date('Y-m-d')) . ').'); }
        elseif (strtotime($d)) { $_SESSION['data_sistema'] = date('Y-m-d', strtotime($d)); Flash::add('info', 'Data do sistema ajustada para ' . dmy($_SESSION['data_sistema']) . '.'); }
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('dashboard/index')));
    }

    function resetar()
    {
        Db::resetar();
        unset($_SESSION['banco_fora']);
        Flash::add('success', 'Massa de dados de referência restaurada (Edital nº 01/2026 — CSP).');
        $this->redirect('dashboard/index');
    }
}
