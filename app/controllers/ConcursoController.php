<?php
/** UC02 - Manter Concurso, Cargos e Localidades (CRUD 1) */
class ConcursoController extends Controller
{
    function index()
    {
        $lista = Concurso::all([], 'id DESC');
        foreach ($lista as &$c) {
            $c['n_cargos'] = Cargo::count(['concurso_id' => $c['id']]);
            $c['n_cand'] = Candidato::count(['concurso_id' => $c['id']]);
        }
        $this->render('concurso/index', ['titulo' => 'Concursos', 'lista' => $lista, 'ativo' => Concurso::ativo()]);
    }

    function novo() { $this->form([], '', [['uf' => '', 'municipio' => '', 'vagas' => '', 'vagas_pcd' => '']]); }

    function editar()
    {
        $c = Concurso::find(get('id'));
        if (!$c) $this->redirect('concurso/index');
        $this->form($c, '', []);
    }

    private function form($c, $cargo, $locs)
    {
        $this->render('concurso/form', ['titulo' => empty($c['id']) ? 'Novo concurso' : 'Editar concurso', 'c' => $c, 'cargo' => $cargo, 'locs' => $locs]);
    }

    private function localidadesPost()
    {
        $rows = [];
        $uf = (array)post('uf', []); $mun = (array)post('municipio', []); $vg = (array)post('vagas', []); $pc = (array)post('vagas_pcd', []);
        foreach ($mun as $i => $m) {
            if (trim($m) === '' && trim($uf[$i] ?? '') === '') continue;
            $rows[] = ['uf' => strtoupper(trim($uf[$i] ?? '')), 'municipio' => trim($m), 'vagas' => $vg[$i] ?? '', 'vagas_pcd' => $pc[$i] ?? ''];
        }
        return $rows;
    }

    private function problemasLocalidades($rows)
    {
        $p = [];
        foreach ($rows as $r) if ((int)$r['vagas_pcd'] > (int)$r['vagas']) { $p[] = 'Vagas para deficientes não podem exceder as vagas totais.'; break; }
        return $p;
    }

    function salvar()
    {
        $id = (int)post('id');
        $d = ['empresa' => post('empresa'), 'edital' => post('edital'), 'data_publicacao' => post('data_publicacao'), 'taxa' => post('taxa'),
              'inscricao_inicio' => post('inscricao_inicio'), 'inscricao_fim' => post('inscricao_fim'), 'pct_conjunto' => post('pct_conjunto', 30)];
        $obrig = ['empresa' => 'Empresa-objeto', 'edital' => 'Nº do edital', 'data_publicacao' => 'Data de publicação', 'taxa' => 'Taxa de inscrição',
                  'inscricao_inicio' => 'Início das inscrições', 'inscricao_fim' => 'Término das inscrições'];
        $prob = [];
        foreach ($obrig as $k => $n) if ($d[$k] === '') $prob[] = "Campo obrigatório não informado: $n.";
        if ($d['inscricao_inicio'] && $d['inscricao_fim'] && ($d['inscricao_fim'] < $d['inscricao_inicio'] || ($d['data_publicacao'] && $d['inscricao_inicio'] < $d['data_publicacao']))) {
            $prob[] = 'Período de inscrições inválido.';
        }
        $cargoNome = post('cargo');
        $locs = $this->localidadesPost();
        $prob = array_merge($prob, $this->problemasLocalidades($locs));

        if (!$this->avisos($prob)) { $this->form($d + ['id' => $id], $cargoNome, $locs ?: [['uf' => '', 'municipio' => '', 'vagas' => '', 'vagas_pcd' => '']]); return; }

        if ($id) {
            Concurso::update($id, $d);
            Flash::add('success', 'Concurso alterado com sucesso.');
        } else {
            $id = Concurso::create($d);
            if ($cargoNome !== '') {
                $cid = Cargo::create(['concurso_id' => $id, 'nome' => $cargoNome]);
                foreach ($locs as $l) Localidade::create($l + ['cargo_id' => $cid]);
            }
            $_SESSION['concurso_id'] = $id;
            Flash::add('success', 'Concurso cadastrado com sucesso.');
        }
        $this->redirect('concurso/ver', ['id' => $id]);
    }

    function ver()
    {
        $c = Concurso::find(get('id'));
        if (!$c) $this->redirect('concurso/index');
        $cargos = Cargo::doConcurso($c['id']);
        foreach ($cargos as &$cg) {
            $cg['locs'] = Localidade::doCargo($cg['id']);
            $cg['provas'] = Prova::doCargo($cg['id']);
        }
        $this->render('concurso/ver', ['titulo' => 'Concurso ' . $c['edital'], 'c' => $c, 'cargos' => $cargos]);
    }

    function ativar() { $_SESSION['concurso_id'] = (int)post('id'); Flash::add('info', 'Concurso definido como ativo.'); $this->redirect('concurso/index'); }

    function excluir()
    {
        Concurso::remover((int)post('id'));
        unset($_SESSION['concurso_id']);
        Flash::add('success', 'Concurso excluído.');
        $this->redirect('concurso/index');
    }

    function addcargo()
    {
        $cid = (int)post('concurso_id');
        $locs = $this->localidadesPost();
        if (!$this->avisos($this->problemasLocalidades($locs))) $this->redirect('concurso/ver', ['id' => $cid]);
        if (post('cargo') === '') Flash::add('warning', 'Campo obrigatório não informado: Cargo.');
        $id = Cargo::create(['concurso_id' => $cid, 'nome' => post('cargo')]);
        foreach ($locs as $l) Localidade::create($l + ['cargo_id' => $id]);
        Flash::add('success', 'Cargo cadastrado.');
        $this->redirect('concurso/ver', ['id' => $cid]);
    }

    function delcargo() { Cargo::remover((int)post('id')); Flash::add('success', 'Cargo excluído.'); $this->redirect('concurso/ver', ['id' => (int)post('concurso_id')]); }

    function addlocalidade()
    {
        $locs = $this->localidadesPost();
        if ($this->avisos($this->problemasLocalidades($locs))) {
            foreach ($locs as $l) Localidade::create($l + ['cargo_id' => (int)post('cargo_id')]);
            Flash::add('success', 'Localidade cadastrada.');
        }
        $this->redirect('concurso/ver', ['id' => (int)post('concurso_id')]);
    }

    function dellocalidade() { Localidade::destroy((int)post('id')); Flash::add('success', 'Localidade excluída.'); $this->redirect('concurso/ver', ['id' => (int)post('concurso_id')]); }
}
