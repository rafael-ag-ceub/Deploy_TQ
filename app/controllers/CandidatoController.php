<?php
/** UC04 - Cadastrar Candidato (CRUD 3) */
class CandidatoController extends Controller
{
    function index()
    {
        $c = Concurso::ativo();
        $q = get('q');
        $lista = $c ? Candidato::buscar($c['id'], $q) : [];
        $loc = []; $cg = [];
        foreach ($lista as $x) {
            if (!isset($loc[$x['localidade_id']])) $loc[$x['localidade_id']] = Localidade::rotulo(Localidade::find($x['localidade_id']));
            if (!isset($cg[$x['cargo_id']])) $cg[$x['cargo_id']] = (Cargo::find($x['cargo_id'])['nome'] ?? '—');
        }
        $this->render('candidato/index', ['titulo' => 'Candidatos', 'c' => $c, 'lista' => $lista, 'q' => $q, 'loc' => $loc, 'cg' => $cg]);
    }

    private function opcoes()
    {
        $c = Concurso::ativo();
        $cargos = $c ? Cargo::doConcurso($c['id']) : [];
        foreach ($cargos as &$cg) $cg['locs'] = Localidade::doCargo($cg['id']);
        return [$c, $cargos];
    }

    function novo()
    {
        [$c, $cargos] = $this->opcoes();
        $this->render('candidato/form', ['titulo' => 'Novo candidato', 'c' => $c, 'cargos' => $cargos, 'cand' => ['pcd' => 0, 'uf' => 'DF'],
                                         'limite' => Concurso::limiteCadastro($c)]);
    }

    function editar()
    {
        [$c, $cargos] = $this->opcoes();
        $cand = Candidato::find(get('id'));
        if (!$cand) $this->redirect('candidato/index');
        $this->render('candidato/form', ['titulo' => 'Editar candidato', 'c' => $c, 'cargos' => $cargos, 'cand' => $cand, 'limite' => Concurso::limiteCadastro($c)]);
    }

    function salvar()
    {
        $id = (int)post('id');
        $c = Concurso::ativo();
        $d = [];
        foreach (['nome', 'cpf', 'nascimento', 'sexo', 'email', 'telefone', 'logradouro', 'numero', 'complemento', 'bairro', 'cep', 'cidade', 'uf', 'cargo_id', 'localidade_id', 'deficiencia'] as $k) $d[$k] = post($k);
        $d['pcd'] = post('pcd') ? 1 : 0;
        if (!$d['pcd']) $d['deficiencia'] = '';
        $prob = [];
        foreach (['nome' => 'Nome', 'cpf' => 'CPF', 'nascimento' => 'Data de nascimento', 'cargo_id' => 'Cargo', 'localidade_id' => 'Localidade'] as $k => $n) {
            if ($d[$k] === '') $prob[] = "Campo obrigatório não informado: $n.";
        }
        if (!$id && $c && hoje() > Concurso::limiteCadastro($c)) $prob[] = 'Prazo para cadastramento de candidatos encerrado.';
        if ($d['cpf'] !== '' && (!cpfValido($d['cpf']) || ($c && Candidato::cpfDuplicado($c['id'], $d['cpf'], $id)))) $prob[] = 'CPF inválido ou já cadastrado neste concurso.';
        if ($d['pcd'] && $d['deficiencia'] === '') $prob[] = 'Campo obrigatório não informado: Qual deficiência.';

        if (!$this->avisos($prob)) {
            [$c, $cargos] = $this->opcoes();
            $this->render('candidato/form', ['titulo' => $id ? 'Editar candidato' : 'Novo candidato', 'c' => $c, 'cargos' => $cargos, 'cand' => $d + ['id' => $id],
                                             'limite' => Concurso::limiteCadastro($c)]);
            return;
        }
        if ($id) {
            Candidato::update($id, $d);
            Flash::add('success', 'Candidato alterado com sucesso.');
        } else {
            $d['concurso_id'] = $c['id'];
            $d['inscricao'] = Candidato::proximaInscricao($c['id']);
            $d['criado_em'] = date('Y-m-d H:i:s');
            Candidato::create($d);
            Flash::add('success', 'Candidato cadastrado. Inscrição nº ' . $d['inscricao'] . '.');
        }
        $this->redirect('candidato/index');
    }

    function excluir()
    {
        Candidato::remover((int)post('id'));
        Flash::add('success', 'Candidato excluído.');
        $this->redirect('candidato/index');
    }
}
