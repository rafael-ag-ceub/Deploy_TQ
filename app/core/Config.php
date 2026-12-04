<?php
class Config
{
    private static $c = [];
    static function load(array $c) { self::$c = $c; }
    static function get($k, $d = null) { return self::$c[$k] ?? $d; }
    static function rigido() { return !empty(self::$c['regras_rigidas']); }
}
