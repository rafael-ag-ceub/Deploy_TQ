<?php
/** Candidatos e registro de aplicação das provas (UC04, UC06) */
class Candidato extends Model
{
    protected static $table = 'candidatos';
    protected static $fields = ['concurso_id', 'inscricao', 'nome', 'cpf', 'nascimento', 'sexo', 'email', 'telefone', 'logradouro', 'numero',
        'complemento', 'bairro', 'cep', 'cidade', 'uf', 'cargo_id', 'localidade_id', 'pcd', 'deficiencia', 'criado_em'];
    protected static $types = ['concurso_id' => 'int', 'nascimento' => 'date', 'cargo_id' => 'int', 'localidade_id' => 'int', 'pcd' => 'int'];

    /** RF009: número de inscrição automático e sequencial (ex.: 2026000001) */
    static function proximaInscricao($concursoId)
    {
        $c = Concurso::find($concursoId);
        $ano = $c && $c['inscricao_inicio'] ? date('Y', strtotime($c['inscricao_inicio'])) : date('Y');
        $max = 0;
        foreach (static::all(['concurso_id' => $concursoId]) as $x) $max = max($max, (int)$x['inscricao']);
        return $max ? (string)($max + 1) : $ano . '000001';
    }

    static function porInscricao($concursoId, $inscricao)
    {
        return static::first(['concurso_id' => $concursoId, 'inscricao' => trim($inscricao)]);
    }

    static function cpfDuplicado($concursoId, $cpf, $ignorarId = null)
    {
        $d = preg_replace('/\D/', '', $cpf);
        foreach (static::all(['concurso_id' => $concursoId]) as $x) {
            if ($ignorarId && (int)$x['id'] === (int)$ignorarId) continue;
            if (preg_replace('/\D/', '', $x['cpf']) === $d && $d !== '') return true;
        }
        return false;
    }

    static function buscar($concursoId, $q = '')
    {
        $l = static::all(['concurso_id' => $concursoId], 'inscricao');
        if ($q === '') return $l;
        $q = mb_strtolower($q);
        $qd = preg_replace('/\D/', '', $q);
        return array_values(array_filter($l, function ($c) use ($q, $qd) {
            return mb_strpos(mb_strtolower($c['nome']), $q) !== false
                || ($qd !== '' && (strpos(preg_replace('/\D/', '', $c['cpf']), $qd) !== false || strpos($c['inscricao'], $qd) !== false));
        }));
    }

    static function remover($id)
    {
        Aplicacao::destroyWhere(['candidato_id' => $id]);
        Alocacao::destroyWhere(['candidato_id' => $id]);
        Nota::destroyWhere(['candidato_id' => $id]);
        Resultado::destroyWhere(['candidato_id' => $id]);
        Recurso::destroyWhere(['candidato_id' => $id]);
        static::destroy($id);
    }
}

class Aplicacao extends Model
{
    protected static $table = 'aplicacoes';
    protected static $fields = ['prova_id', 'candidato_id', 'situacao', 'respostas'];
    protected static $types = ['prova_id' => 'int', 'candidato_id' => 'int'];

    static function get($provaId, $candId) { return static::first(['prova_id' => $provaId, 'candidato_id' => $candId]); }

    /** Normaliza a sequência de respostas; alternativa fora de A-E gera aviso (UC06 E1) */
    static function normalizar($texto, $prova)
    {
        $out = ''; $erros = [];
        $n = Prova::nQuestoes($prova);
        for ($i = 0; $i < $n; $i++) {
            $c = strtoupper($texto[$i] ?? '-');
            if (in_array($c, ['A', 'B', 'C', 'D', 'E'], true)) { $out .= $c; continue; }
            if ($c !== '-' && trim($c) !== '') $erros[] = 'Alternativa inválida na questão ' . ((int)$prova['q_ini'] + $i) . '. Use A, B, C, D ou E.';
            $out .= '-';
        }
        return [$out, $erros];
    }

    static function salvar($provaId, $candId, $situacao, $respostas)
    {
        $a = static::get($provaId, $candId);
        $d = ['prova_id' => $provaId, 'candidato_id' => $candId, 'situacao' => $situacao, 'respostas' => $respostas];
        if ($a) static::update($a['id'], $d); else static::create($d);
    }
}
