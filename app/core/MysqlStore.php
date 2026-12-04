<?php
/** Persistência em MySQL (PDO). Cria o banco e as tabelas sozinho na primeira execução. */
class MysqlStore implements Store
{
    private $pdo;

    function __construct(array $c)
    {
        if (!extension_loaded('pdo_mysql')) throw new RuntimeException('Extensão pdo_mysql não está habilitada.');
        $pdo = new PDO("mysql:host={$c['host']};port={$c['port']};charset=utf8mb4", $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 2,
        ]);
        $db = preg_replace('/[^a-zA-Z0-9_]/', '', $c['name']);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$db`");
        $pdo->exec("SET SESSION sql_mode=''");   // sem restrições de tipo/tamanho
        $this->pdo = $pdo;
        if (!$pdo->query("SHOW TABLES LIKE 'usuarios'")->fetchColumn()) {
            $this->executarScript(file_get_contents(ROOT . '/database/schema.sql'));
        }
    }

    function nome() { return 'mysql'; }

    private function executarScript($sql)
    {
        $sql = preg_replace('/^\s*--.*$/m', '', $sql);
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $s) $this->pdo->exec($s);
    }

    private function col($k) { return preg_replace('/[^a-zA-Z0-9_]/', '', $k); }

    private function where($w, &$p)
    {
        if (!$w) return '';
        $parts = [];
        foreach ($w as $k => $v) {
            $k = $this->col($k);
            if ($v === null) $parts[] = "`$k` IS NULL";
            elseif (is_array($v)) {
                if (!$v) { $parts[] = '1=0'; continue; }
                $parts[] = "`$k` IN (" . implode(',', array_fill(0, count($v), '?')) . ")";
                foreach ($v as $x) $p[] = $x;
            } else { $parts[] = "`$k`=?"; $p[] = $v; }
        }
        return ' WHERE ' . implode(' AND ', $parts);
    }

    private function order($o)
    {
        if (!$o) return '';
        $out = [];
        foreach (explode(',', $o) as $p) {
            $p = preg_split('/\s+/', trim($p));
            $c = $this->col($p[0]);
            if ($c === '') continue;
            $out[] = "`$c`" . ((isset($p[1]) && strtolower($p[1]) === 'desc') ? ' DESC' : '');
        }
        return $out ? ' ORDER BY ' . implode(', ', $out) : '';
    }

    private function norm(array $d)
    {
        foreach ($d as $k => $v) if ($v === '') $d[$k] = null;
        return $d;
    }

    function all($t, $where = [], $order = null)
    {
        $p = [];
        $st = $this->pdo->prepare('SELECT * FROM `' . $this->col($t) . '`' . $this->where($where, $p) . $this->order($order));
        $st->execute($p);
        return $st->fetchAll();
    }
    function find($t, $id) { return $this->first($t, ['id' => $id]); }
    function first($t, $where = [], $order = null) { $r = $this->all($t, $where, $order); return $r[0] ?? null; }
    function count($t, $where = [])
    {
        $p = [];
        $st = $this->pdo->prepare('SELECT COUNT(*) FROM `' . $this->col($t) . '`' . $this->where($where, $p));
        $st->execute($p);
        return (int)$st->fetchColumn();
    }

    function insert($t, array $d)
    {
        $d = $this->norm($d); unset($d['id']);
        $cols = array_map([$this, 'col'], array_keys($d));
        $st = $this->pdo->prepare('INSERT INTO `' . $this->col($t) . '` (`' . implode('`,`', $cols) . '`) VALUES (' . implode(',', array_fill(0, count($d), '?')) . ')');
        $st->execute(array_values($d));
        return (int)$this->pdo->lastInsertId();
    }

    function update($t, $id, array $d)
    {
        $d = $this->norm($d); unset($d['id']);
        if (!$d) return;
        $set = implode(',', array_map(function ($k) { return '`' . $this->col($k) . '`=?'; }, array_keys($d)));
        $st = $this->pdo->prepare('UPDATE `' . $this->col($t) . "` SET $set WHERE id=?");
        $st->execute(array_merge(array_values($d), [$id]));
    }

    function delete($t, $id) { $this->pdo->prepare('DELETE FROM `' . $this->col($t) . '` WHERE id=?')->execute([$id]); }

    function deleteWhere($t, array $where)
    {
        $p = [];
        $sql = 'DELETE FROM `' . $this->col($t) . '`' . $this->where($where, $p);
        $this->pdo->prepare($sql)->execute($p);
    }

    function truncateAll()
    {
        foreach (Db::tabelas() as $t) $this->pdo->exec('TRUNCATE TABLE `' . $this->col($t) . '`');
    }
}
