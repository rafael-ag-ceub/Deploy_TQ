<?php
/** Fábrica do Store: tenta MySQL e, se não houver, cai para JSON automaticamente. */
class Db
{
    private static $store;
    private static $aviso = '';

    static function tabelas()
    {
        return ['usuarios', 'concursos', 'cargos', 'localidades', 'provas', 'candidatos', 'locais_prova', 'alocacoes',
                'aplicacoes', 'gabarito_oficial', 'notas', 'resultados', 'recursos', 'pagamentos', 'auditoria', 'casos_teste'];
    }

    static function boot()
    {
        if (self::$store) return;
        $modo = Config::get('driver', 'auto');
        if ($modo !== 'json') {
            try {
                self::$store = new MysqlStore(Config::get('db'));
            } catch (Throwable $e) {
                self::$aviso = $e->getMessage();
                if ($modo === 'mysql') throw $e;
            }
        }
        if (!self::$store) self::$store = new JsonStore(ROOT . '/storage/data');
        if (self::$store->count('usuarios') === 0) Seeder::run();
    }

    static function store() { self::boot(); return self::$store; }
    static function driver() { return self::$store ? self::$store->nome() : 'json'; }
    static function aviso() { return self::$aviso; }

    /** Apaga tudo e recarrega a massa de dados de referência */
    static function resetar()
    {
        self::store()->truncateAll();
        Seeder::run();
    }
}
