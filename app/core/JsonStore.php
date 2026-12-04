<?php
/** Persistência em arquivos JSON (modo demonstração, sem MySQL). */
class JsonStore implements Store
{
    private $dir;
    private $cache = [];

    function __construct($dir)
    {
        if (!is_dir($dir)) @mkdir($dir, 0777, true);
        $this->dir = $dir;
    }

    function nome() { return 'json'; }

    private function load($t)
    {
        if (isset($this->cache[$t])) return $this->cache[$t];
        $f = "{$this->dir}/$t.json";
        $d = ['seq' => 0, 'rows' => []];
        if (is_file($f)) {
            $j = json_decode(file_get_contents($f), true);
            if (is_array($j)) $d = $j;
        }
        return $this->cache[$t] = $d;
    }

    private function save($t, $d)
    {
        $this->cache[$t] = $d;
        $ok = @file_put_contents("{$this->dir}/$t.json", json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
        if ($ok === false) throw new RuntimeException("Sem permissão de escrita em storage/data");
    }

    private function match($r, $w)
    {
        foreach ($w as $k => $v) {
            $x = $r[$k] ?? null;
            if ($v === null) { if ($x !== null && $x !== '') return false; }
            elseif (is_array($v)) { if (!in_array((string)$x, array_map('strval', $v), true)) return false; }
            elseif ((string)$x !== (string)$v) return false;
        }
        return true;
    }

    private function sort(array $rows, $order)
    {
        if (!$order) return $rows;
        $keys = [];
        foreach (explode(',', $order) as $p) {
            $p = preg_split('/\s+/', trim($p));
            $keys[] = [$p[0], isset($p[1]) && strtolower($p[1]) === 'desc'];
        }
        usort($rows, function ($a, $b) use ($keys) {
            foreach ($keys as [$k, $desc]) {
                $x = $a[$k] ?? ''; $y = $b[$k] ?? '';
                $c = (is_numeric($x) && is_numeric($y)) ? ($x <=> $y) : strcasecmp((string)$x, (string)$y);
                if ($c) return $desc ? -$c : $c;
            }
            return 0;
        });
        return $rows;
    }

    function all($t, $where = [], $order = null)
    {
        $rows = array_values(array_filter($this->load($t)['rows'], function ($r) use ($where) { return $this->match($r, $where); }));
        return $this->sort($rows, $order);
    }
    function find($t, $id) { foreach ($this->load($t)['rows'] as $r) if ((string)$r['id'] === (string)$id) return $r; return null; }
    function first($t, $where = [], $order = null) { $r = $this->all($t, $where, $order); return $r[0] ?? null; }
    function count($t, $where = []) { return count($this->all($t, $where)); }

    function insert($t, array $d)
    {
        $db = $this->load($t);
        $id = ++$db['seq'];
        unset($d['id']);
        $db['rows'][] = ['id' => $id] + $d;
        $this->save($t, $db);
        return $id;
    }

    function update($t, $id, array $d)
    {
        $db = $this->load($t);
        foreach ($db['rows'] as $i => $r) {
            if ((string)$r['id'] === (string)$id) { unset($d['id']); $db['rows'][$i] = $d + $r; break; }
        }
        $this->save($t, $db);
    }

    function delete($t, $id)
    {
        $db = $this->load($t);
        $db['rows'] = array_values(array_filter($db['rows'], function ($r) use ($id) { return (string)$r['id'] !== (string)$id; }));
        $this->save($t, $db);
    }

    function deleteWhere($t, array $where)
    {
        $db = $this->load($t);
        $db['rows'] = array_values(array_filter($db['rows'], function ($r) use ($where) { return !$this->match($r, $where); }));
        $this->save($t, $db);
    }

    function truncateAll()
    {
        $this->cache = [];
        foreach (glob("{$this->dir}/*.json") as $f) @unlink($f);
    }
}
