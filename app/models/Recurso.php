<?php
/** Recursos (UC08) */
class Recurso extends Model
{
    protected static $table = 'recursos';
    protected static $fields = ['candidato_id', 'prova_id', 'questao', 'situacao', 'nova_alternativa', 'criado_em'];
    protected static $types = ['candidato_id' => 'int', 'prova_id' => 'int', 'questao' => 'int'];

    /** Registra o resultado da análise e recorrige. Retorna a mensagem do caso de uso. */
    static function julgar($id, $resultado, $nova = '')
    {
        $r = static::find($id);
        $prova = $r ? Prova::find($r['prova_id']) : null;
        if (!$r || !$prova) return 'Recurso não encontrado.';
        $q = (int)$r['questao'];
        $mapa = GabaritoOficial::mapa($prova['id']);
        $ant = isset($mapa[$q]) ? $mapa[$q]['alt'] . ($mapa[$q]['anulada'] ? ' (anulada)' : '') : '—';

        if ($resultado === 'alterar') {
            GabaritoOficial::definir($prova['id'], $q, strtoupper($nova ?: ($mapa[$q]['alt'] ?? 'A')), 0);
            static::update($id, ['situacao' => 'Deferido', 'nova_alternativa' => strtoupper($nova)]);
            Correcao::processar($prova['cargo_id']);
            Auditoria::log('Recurso deferido (mudança de gabarito) - ' . $prova['codigo'], "Q$q: $ant", "Q$q: " . strtoupper($nova));
            return 'Recurso deferido. Notas recalculadas.';
        }
        if ($resultado === 'anular') {
            GabaritoOficial::definir($prova['id'], $q, $mapa[$q]['alt'] ?? 'A', 1);
            static::update($id, ['situacao' => 'Anulada']);
            Correcao::processar($prova['cargo_id']);
            Auditoria::log('Questão anulada - ' . $prova['codigo'], "Q$q: $ant", "Q$q: anulada");
            return 'Questão anulada. Notas recalculadas.';
        }
        static::update($id, ['situacao' => 'Indeferido']);
        Auditoria::log('Recurso indeferido - ' . $prova['codigo'], "Q$q", 'Indeferido');
        return 'Recurso indeferido.';
    }
}
