<?php
class Flash
{
    static function add($tipo, $msg) { $_SESSION['flash'][] = [$tipo, $msg]; }
    static function pull() { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }
}
