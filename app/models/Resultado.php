<?php
/** Resultado da correção + serviço de correção/eliminação/classificação (UC07, UC10) */
class Resultado extends Model
{
    protected static $table = 'resultados';
    protected static $fields = ['candidato_id', 'cargo_id', 'nota_ponderada', 'pct_conjunto', 'situacao', 'motivo', 'detalhes'];
    protected static $types = ['candidato_id' => 'int', 'cargo_id' => 'int', 'nota_ponderada' => 'float', 'pct_conjunto' => 'float'];

    /** Compara dois candidatos: retorna [sinal, motivo]. Ordem: nota ponderada, provas de desempate, mais idoso. */
    static function comparar($a, $b, array $criterios)
    {
        if ($a['nota_ponderada'] != $b['nota_ponderada']) return [$b['nota_ponderada'] <=> $a['nota_ponderada'], 'Nota ponderada'];
        foreach ($criterios as $p) {
            $x = $a['det'][$p['id']]['pontos'] ?? 0; $y = $b['det'][$p['id']]['pontos'] ?? 0;
            if ($x != $y) return [$y <=> $x, 'Desempate pela prova ' . $p['codigo']];
        }
        $na = $a['cand']['nascimento'] ?: '9999-12-31'; $nb = $b['cand']['nascimento'] ?: '9999-12-31';
        if ($na !== $nb) return [strcmp($na, $nb), 'Desempate pelo candidato mais idoso'];
        return [strcmp($a['cand']['inscricao'], $b['cand']['inscricao']), 'Ordem de inscrição'];
    }

    /** Resultado final com classificação por cargo (e localidade, opcional) */
    static function classificacao($cargoId, $localidadeId = null)
    {
        $criterios = array_values(array_filter(Prova::all(['cargo_id' => $cargoId], 'ordem_desempate'), function ($p) { return $p['ordem_desempate'] !== null && $p['ordem_desempate'] !== ''; }));
        $lista = [];
        foreach (static::all(['cargo_id' => $cargoId, 'situacao' => 'classificavel']) as $r) {
            $c = Candidato::find($r['candidato_id']);
            if (!$c || ($localidadeId && (int)$c['localidade_id'] !== (int)$localidadeId)) continue;
            $r['cand'] = $c; $r['det'] = json_decode($r['detalhes'], true) ?: [];
            $lista[] = $r;
        }
        usort($lista, function ($a, $b) use ($criterios) { return static::comparar($a, $b, $criterios)[0]; });
        foreach ($lista as $i => &$r) {
            $r['pos'] = $i + 1;
            $r['criterio'] = $i > 0 ? static::comparar($lista[$i - 1], $r, $criterios)[1] : '';
        }
        return $lista;
    }

    static function eliminados($cargoId, $localidadeId = null)
    {
        $out = [];
        foreach (static::all(['cargo_id' => $cargoId, 'situacao' => 'eliminado']) as $r) {
            $c = Candidato::find($r['candidato_id']);
            if (!$c || ($localidadeId && (int)$c['localidade_id'] !== (int)$localidadeId)) continue;
            $r['cand'] = $c; $out[] = $r;
        }
        return $out;
    }
}

class Correcao
{
    /**
     * UC07: compara os gabaritos com o gabarito oficial, soma pontos, aplica pesos e
     * elimina por prova eliminatória e pelo conjunto de provas. Retorna nº de candidatos corrigidos.
     */
    static function processar($cargoId)
    {
        $cargo = Cargo::find($cargoId);
        if (!$cargo) return 0;
        $concurso = Concurso::find($cargo['concurso_id']);
        $minConjunto = (float)($concurso['pct_conjunto'] ?? 30);
        $provas = Prova::all(['cargo_id' => $cargoId], 'codigo');
        $gab = [];
        foreach ($provas as $p) if ($p['tipo'] === 'objetiva') $gab[$p['id']] = GabaritoOficial::mapa($p['id']);

        Resultado::destroyWhere(['cargo_id' => $cargoId]);
        $n = 0;
        foreach (Candidato::all(['cargo_id' => $cargoId], 'inscricao') as $c) {
            $temDados = false; $det = []; $obtidos = 0; $possiveis = 0; $ponderada = 0; $motivos = [];
            foreach ($provas as $p) {
                $pos = Prova::possiveis($p);
                $apl = Aplicacao::get($p['id'], $c['id']);
                $nota = Nota::valor($p['id'], $c['id']);
                if ($apl || $nota !== null) $temDados = true;
                $presente = !$apl || $apl['situacao'] !== 'ausente';
                $pts = 0; $acertos = null;
                if ($p['tipo'] === 'objetiva') {
                    if ($apl && $presente) {
                        $acertos = 0; $resp = (string)$apl['respostas'];
                        for ($q = (int)$p['q_ini']; $q <= (int)$p['q_fim']; $q++) {
                            $g = $gab[$p['id']][$q] ?? null;
                            if (!$g) continue;
                            $r = $resp[$q - (int)$p['q_ini']] ?? '-';
                            if ($g['anulada'] || $r === $g['alt']) $acertos++;   // anulada: ponto para todos os presentes
                        }
                        $pts = $acertos * (float)$p['pontos_questao'];
                    }
                } elseif ($presente && $nota !== null) {
                    $pts = $nota;
                }
                $pct = $pos > 0 ? $pts / $pos * 100 : 0;
                if ($p['carater'] === 'eliminatoria' && $pct < (float)$p['pct_min']) {
                    $motivos[] = 'Eliminado na prova ' . $p['codigo'] . ' (' . num($pct) . '% < ' . num($p['pct_min'], 0) . '%)';
                }
                $det[$p['id']] = ['codigo' => $p['codigo'], 'pontos' => $pts, 'possiveis' => $pos, 'pct' => round($pct, 2),
                                  'acertos' => $acertos, 'peso' => (float)$p['peso'], 'ausente' => !$presente];
                $obtidos += $pts; $possiveis += $pos; $ponderada += $pts * (float)$p['peso'];
            }
            if (!$temDados) continue;
            $conj = $possiveis > 0 ? $obtidos / $possiveis * 100 : 0;
            if ($conj < $minConjunto) $motivos[] = 'Eliminado pelo conjunto de provas (' . num($conj) . '% < ' . num($minConjunto, 0) . '%)';
            Resultado::create([
                'candidato_id' => $c['id'], 'cargo_id' => $cargoId, 'nota_ponderada' => round($ponderada, 2),
                'pct_conjunto' => round($conj, 2), 'situacao' => $motivos ? 'eliminado' : 'classificavel',
                'motivo' => implode('; ', $motivos), 'detalhes' => json_encode($det),
            ]);
            $n++;
        }
        return $n;
    }
}
