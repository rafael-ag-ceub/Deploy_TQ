<?php
class Auth
{
    static function check() { return !empty($_SESSION['user']); }
    static function user() { return $_SESSION['user'] ?? null; }
    static function perfil() { return $_SESSION['user']['perfil'] ?? ''; }
    static function login($login, $nome, $perfil) { $_SESSION['user'] = compact('login', 'nome', 'perfil'); }
    static function setPerfil($p) { if (isset($_SESSION['user'])) $_SESSION['user']['perfil'] = $p; }
    static function logout() { unset($_SESSION['user']); }
}
