<?php
/**
 * Model base (camada de acesso a dados). Cada Model declara a tabela, os campos
 * permitidos e os tipos ($types) para converter entradas sem barrar o usuário.
 */
abstract class Model
{
    protected static $table;
    protected static $fields = [];
    protected static $types = [];   // campo => int | float | date

    static function all($where = [], $order = 'id') { return Db::store()->all(static::$table, $where, $order); }
    static function find($id) { return $id === null || $id === '' ? null : Db::store()->find(static::$table, $id); }
    static function first($where = [], $order = null) { return Db::store()->first(static::$table, $where, $order); }
    static function count($where = []) { return Db::store()->count(static::$table, $where); }
    static function create(array $d) { return Db::store()->insert(static::$table, static::clean($d)); }
    static function update($id, array $d) { Db::store()->update(static::$table, $id, static::clean($d)); }
    static function destroy($id) { Db::store()->delete(static::$table, $id); }
    static function destroyWhere(array $w) { Db::store()->deleteWhere(static::$table, $w); }

    protected static function clean(array $d)
    {
        $d = array_intersect_key($d, array_flip(static::$fields));
        foreach ($d as $k => $val) {
            $t = static::$types[$k] ?? null;
            if ($t === null || $val === null) continue;
            if ($t === 'int') $d[$k] = ($val === '' || !is_numeric($val)) ? null : (int)$val;
            elseif ($t === 'float') { $val = str_replace(',', '.', (string)$val); $d[$k] = is_numeric($val) ? (float)$val : null; }
            elseif ($t === 'date') $d[$k] = ($val !== '' && strtotime($val)) ? date('Y-m-d', strtotime($val)) : null;
        }
        return $d;
    }
}
