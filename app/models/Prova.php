<?php
/** Provas, gabarito oficial e notas (UC03, UC07) */
class Prova extends Model
{
    protected static $table = 'provas';
    protected static $fields = ['cargo_id', 'codigo', 'tipo', 'area', 'q_ini', 'q_fim', 'pontos_questao', 'peso', 'carater', 'data_prova', 'pct_min', 'ordem_desempate'];
    protected static $types = ['cargo_id' => 'int', 'q_ini' => 'int', 'q_fim' => 'int', 'pontos_questao' => 'float', 'peso' => 'float',
                               'data_prova' => 'date', 'pct_min' => 'float', 'ordem_desempate' => 'int'];

    static function doCargo($cargoId) { return static::all(['cargo_id' => $cargoId], 'codigo'); }

    static function nQuestoes($p)
    {
        if (!$p || $p['tipo'] !== 'objetiva' || $p['q_ini'] === null || $p['q_fim'] === null) return 0;
        return max(0, (int)$p['q_fim'] - (int)$p['q_ini'] + 1);
    }

    /** Pontos possíveis: objetiva = nº de questões x pontuação; discursiva/prática = nota de 0 a 10 */
    static function possiveis($p)
    {
        return $p['tipo'] === 'objetiva' ? static::nQuestoes($p) * (float)$p['pontos_questao'] : 10.0;
    }

    static function proximoCodigo($cargoId) { return 'P' . (static::count(['cargo_id' => $cargoId]) + 1); }

    static function tipoNome($t) { return ['objetiva' => 'Objetiva', 'discursiva' => 'Discursiva', 'pratica' => 'Prática'][$t] ?? $t; }

    static function remover($id)
    {
        GabaritoOficial::destroyWhere(['prova_id' => $id]);
        Nota::destroyWhere(['prova_id' => $id]);
        Aplicacao::destroyWhere(['prova_id' => $id]);
        Alocacao::destroyWhere(['prova_id' => $id]);
        LocalProva::destroyWhere(['prova_id' => $id]);
        static::destroy($id);
    }
}

class GabaritoOficial extends Model
{
    protected static $table = 'gabarito_oficial';
    protected static $fields = ['prova_id', 'questao', 'alternativa', 'anulada'];
    protected static $types = ['prova_id' => 'int', 'questao' => 'int', 'anulada' => 'int'];

    /** [questao => ['alt' => 'A', 'anulada' => 0]] */
    static function mapa($provaId)
    {
        $m = [];
        foreach (static::all(['prova_id' => $provaId], 'questao') as $r) $m[(int)$r['questao']] = ['alt' => $r['alternativa'], 'anulada' => (int)$r['anulada'], 'id' => $r['id']];
        return $m;
    }

    /** Sequência "ABCDE..." com '-' nas questões sem resposta */
    static function texto($prova)
    {
        $m = static::mapa($prova['id']); $s = '';
        for ($q = (int)$prova['q_ini']; $q <= (int)$prova['q_fim']; $q++) $s .= $m[$q]['alt'] ?? '-';
        return $s;
    }

    static function definir($provaId, $q, $alt, $anulada = null)
    {
        $m = static::mapa($provaId);
        if (isset($m[$q])) {
            $d = ['alternativa' => $alt];
            if ($anulada !== null) $d['anulada'] = $anulada;
            static::update($m[$q]['id'], $d);
        } else {
            static::create(['prova_id' => $provaId, 'questao' => $q, 'alternativa' => $alt, 'anulada' => (int)$anulada]);
        }
    }

    static function salvarTudo($prova, $texto)
    {
        $m = static::mapa($prova['id']);
        for ($i = 0, $q = (int)$prova['q_ini']; $q <= (int)$prova['q_fim']; $i++, $q++) {
            $c = strtoupper($texto[$i] ?? '-');
            if (!in_array($c, ['A', 'B', 'C', 'D', 'E'], true)) {
                if (isset($m[$q])) static::destroy($m[$q]['id']);
                continue;
            }
            static::definir($prova['id'], $q, $c);
        }
    }
}

class Nota extends Model
{
    protected static $table = 'notas';
    protected static $fields = ['prova_id', 'candidato_id', 'nota'];
    protected static $types = ['prova_id' => 'int', 'candidato_id' => 'int', 'nota' => 'float'];

    static function valor($provaId, $candId)
    {
        $r = static::first(['prova_id' => $provaId, 'candidato_id' => $candId]);
        return ($r && $r['nota'] !== null && $r['nota'] !== '') ? (float)$r['nota'] : null;
    }

    static function salvar($provaId, $candId, $nota)
    {
        $r = static::first(['prova_id' => $provaId, 'candidato_id' => $candId]);
        if ($r) static::update($r['id'], ['nota' => $nota]);
        else static::create(['prova_id' => $provaId, 'candidato_id' => $candId, 'nota' => $nota]);
    }
}
