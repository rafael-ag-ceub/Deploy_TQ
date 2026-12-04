<?php
/** Modelos de apoio: usuários, pagamentos dos bancos (UC11), auditoria (RNF003) e casos de teste */
class Usuario extends Model
{
    protected static $table = 'usuarios';
    protected static $fields = ['login', 'nome', 'perfil', 'senha'];
    static function porLogin($login) { return static::first(['login' => $login]); }
}

class Pagamento extends Model
{
    protected static $table = 'pagamentos';
    protected static $fields = ['concurso_id', 'banco', 'data_pagamento', 'quantidade', 'valor_unitario'];
    protected static $types = ['concurso_id' => 'int', 'data_pagamento' => 'date', 'quantidade' => 'int', 'valor_unitario' => 'float'];

    /** Totais por banco dentro do período [ini, fim] (datas opcionais) */
    static function totais($concursoId, $ini = '', $fim = '', $banco = '')
    {
        $por = [];
        foreach (static::all(['concurso_id' => $concursoId], 'data_pagamento') as $p) {
            if ($ini && $p['data_pagamento'] < $ini) continue;
            if ($fim && $p['data_pagamento'] > $fim) continue;
            if ($banco && $p['banco'] !== $banco) continue;
            $b = $p['banco'];
            $por[$b] = $por[$b] ?? ['banco' => $b, 'quantidade' => 0, 'valor' => 0.0];
            $por[$b]['quantidade'] += (int)$p['quantidade'];
            $por[$b]['valor'] += (int)$p['quantidade'] * (float)$p['valor_unitario'];
        }
        ksort($por);
        return array_values($por);
    }

    static function bancos($concursoId) { return array_values(array_unique(array_column(static::all(['concurso_id' => $concursoId]), 'banco'))); }
}

class Auditoria extends Model
{
    protected static $table = 'auditoria';
    protected static $fields = ['usuario', 'acao', 'anterior', 'novo', 'quando'];

    static function log($acao, $anterior = '', $novo = '')
    {
        static::create(['usuario' => Auth::user()['login'] ?? 'sistema', 'acao' => $acao, 'anterior' => $anterior,
                        'novo' => $novo, 'quando' => date('Y-m-d H:i:s')]);
    }
}

class CasoTeste extends Model
{
    protected static $table = 'casos_teste';
    protected static $fields = ['codigo', 'uc', 'titulo', 'status', 'obs'];

    static function resumo()
    {
        $r = ['total' => 0, 'passou' => 0, 'falhou' => 0, 'pendente' => 0];
        foreach (static::all() as $c) {
            $r['total']++;
            if ($c['status'] === 'passou') $r['passou']++;
            elseif ($c['status'] === 'falhou') $r['falhou']++;
            else $r['pendente']++;
        }
        return $r;
    }
}
