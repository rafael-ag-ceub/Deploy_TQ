<?php
/** Agregado: Concurso -> Cargos -> Localidades (UC02) */
class Concurso extends Model
{
    protected static $table = 'concursos';
    protected static $fields = ['empresa', 'edital', 'data_publicacao', 'taxa', 'inscricao_inicio', 'inscricao_fim', 'pct_conjunto'];
    protected static $types = ['data_publicacao' => 'date', 'taxa' => 'float', 'inscricao_inicio' => 'date', 'inscricao_fim' => 'date', 'pct_conjunto' => 'float'];

    /** Concurso ativo na sessão (ou o primeiro cadastrado) */
    static function ativo()
    {
        $c = static::find($_SESSION['concurso_id'] ?? null);
        if (!$c) { $l = static::all([], 'id DESC'); $c = $l[0] ?? null; }
        return $c;
    }

    /** RF008: cadastro de candidatos até 5 dias após o término das inscrições */
    static function limiteCadastro($c) { return $c && $c['inscricao_fim'] ? addDias($c['inscricao_fim'], 5) : null; }
    /** RF020-022: documentos liberados 7 dias após o término das inscrições */
    static function liberaDocumentos($c) { return $c && $c['inscricao_fim'] ? addDias($c['inscricao_fim'], 7) : null; }

    static function ultimaProva($c)
    {
        $ids = array_column(Cargo::all(['concurso_id' => $c['id']]), 'id');
        $max = null;
        foreach ($ids ? Prova::all(['cargo_id' => $ids]) : [] as $p) {
            if ($p['data_prova'] && ($max === null || $p['data_prova'] > $max)) $max = $p['data_prova'];
        }
        return $max;
    }

    /** RF023: gabarito oficial 1 dia após a última prova */
    static function liberaGabarito($c) { $u = static::ultimaProva($c); return $u ? addDias($u, 1) : null; }

    static function remover($id)
    {
        foreach (Cargo::all(['concurso_id' => $id]) as $cg) Cargo::remover($cg['id']);
        Candidato::destroyWhere(['concurso_id' => $id]);
        Pagamento::destroyWhere(['concurso_id' => $id]);
        static::destroy($id);
    }
}

class Cargo extends Model
{
    protected static $table = 'cargos';
    protected static $fields = ['concurso_id', 'nome'];
    protected static $types = ['concurso_id' => 'int'];

    static function doConcurso($cid) { return static::all(['concurso_id' => $cid], 'nome'); }

    static function remover($id)
    {
        foreach (Prova::all(['cargo_id' => $id]) as $p) Prova::remover($p['id']);
        Localidade::destroyWhere(['cargo_id' => $id]);
        static::destroy($id);
    }
}

class Localidade extends Model
{
    protected static $table = 'localidades';
    protected static $fields = ['cargo_id', 'uf', 'municipio', 'vagas', 'vagas_pcd'];
    protected static $types = ['cargo_id' => 'int', 'vagas' => 'int', 'vagas_pcd' => 'int'];

    static function doCargo($cargoId) { return static::all(['cargo_id' => $cargoId], 'municipio'); }
    static function rotulo($l) { return $l ? $l['municipio'] . '/' . $l['uf'] : '—'; }
}
