<?php
/** Locais de prova e alocação de candidatos (UC05) */
class LocalProva extends Model
{
    protected static $table = 'locais_prova';
    protected static $fields = ['prova_id', 'localidade_id', 'local_nome', 'endereco', 'sala', 'capacidade', 'horario'];
    protected static $types = ['prova_id' => 'int', 'localidade_id' => 'int', 'capacidade' => 'int'];

    static function remover($id) { Alocacao::destroyWhere(['local_id' => $id]); static::destroy($id); }

    static function ocupacao($id) { return Alocacao::count(['local_id' => $id]); }
}

class Alocacao extends Model
{
    protected static $table = 'alocacoes';
    protected static $fields = ['prova_id', 'candidato_id', 'local_id'];
    protected static $types = ['prova_id' => 'int', 'candidato_id' => 'int', 'local_id' => 'int'];

    /** Distribui os candidatos de cada localidade nas salas cadastradas, respeitando a capacidade */
    static function alocar($provaId)
    {
        $prova = Prova::find($provaId);
        if (!$prova) return ['alocados' => 0, 'sem_local' => 0];
        static::destroyWhere(['prova_id' => $provaId]);
        $locais = LocalProva::all(['prova_id' => $provaId], 'id');
        $uso = [];
        foreach ($locais as $l) $uso[$l['id']] = 0;
        $alocados = 0; $sem = 0;
        foreach (Localidade::all(['cargo_id' => $prova['cargo_id']], 'id') as $loc) {
            foreach (Candidato::all(['cargo_id' => $prova['cargo_id'], 'localidade_id' => $loc['id']], 'nome') as $c) {
                $dest = null;
                foreach ($locais as $l) {
                    if ($l['localidade_id'] && (int)$l['localidade_id'] !== (int)$loc['id']) continue;
                    if ($uso[$l['id']] < (int)$l['capacidade']) { $dest = $l; break; }
                }
                if ($dest) {
                    static::create(['prova_id' => $provaId, 'candidato_id' => $c['id'], 'local_id' => $dest['id']]);
                    $uso[$dest['id']]++; $alocados++;
                } else $sem++;
            }
        }
        return ['alocados' => $alocados, 'sem_local' => $sem];
    }
}
