<?php
/* Funções utilitárias usadas nas views e controllers */

if (!function_exists('mb_strtolower')) { function mb_strtolower($s) { return strtolower($s); } }
if (!function_exists('mb_strpos')) { function mb_strpos($h, $n) { return strpos($h, $n); } }

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($r = 'dashboard/index', $p = []) {
    $q = 'r=' . str_replace('%2F', '/', rawurlencode($r));
    if ($p) $q .= '&' . http_build_query($p);
    return BASE_URL . '/index.php?' . $q;
}
function asset($p) { return BASE_URL . '/public/' . $p; }
function post($k, $d = '') { return isset($_POST[$k]) ? (is_array($_POST[$k]) ? $_POST[$k] : trim($_POST[$k])) : $d; }
function get($k, $d = '') { return isset($_GET[$k]) ? trim($_GET[$k]) : $d; }

function dmy($d) { if (!$d) return '—'; $t = strtotime($d); return $t ? date('d/m/Y', $t) : e($d); }
function dmyhm($d) { if (!$d) return '—'; $t = strtotime($d); return $t ? date('d/m/Y \à\s H:i', $t) : e($d); }
function money($v) { return 'R$ ' . number_format((float)$v, 2, ',', '.'); }
function num($v, $d = 1) { return number_format((float)$v, $d, ',', '.'); }

/** Data do sistema (ajustável para simular os prazos dos testes) */
function hoje() { return $_SESSION['data_sistema'] ?? date('Y-m-d'); }
function addDias($d, $n) { return date('Y-m-d', strtotime($d . ' ' . sprintf('%+d', (int)$n) . ' day')); }

function sel($a, $b) { return (string)$a === (string)$b ? 'selected' : ''; }
function chk($c) { return $c ? 'checked' : ''; }
function v($arr, $k, $d = '') {
    $x = is_array($arr) && isset($arr[$k]) ? $arr[$k] : $d;
    if (is_string($x) && preg_match('/^\d+\.\d+$/', $x)) $x = rtrim(rtrim($x, '0'), '.');   // DECIMAL do MySQL: 2.00 -> 2
    return e($x);
}

function perfilNome($p) {
    return ['selecao' => 'Departamento de Seleção', 'resultados' => 'Departamento de Resultados', 'supervisor' => 'Supervisor de Seleção'][$p] ?? $p;
}

/** Valida CPF (dígitos verificadores) */
function cpfValido($cpf) {
    $c = preg_replace('/\D/', '', (string)$cpf);
    if (strlen($c) != 11 || preg_match('/^(\d)\1{10}$/', $c)) return false;
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $i = 0; $i < $t; $i++) $d += $c[$i] * (($t + 1) - $i);
        $d = ((10 * $d) % 11) % 10;
        if ($c[$t] != $d) return false;
    }
    return true;
}

/** Ícones SVG (traço) usados na interface */
function icone($n, $s = 18)
{
    static $p = [
        'home' => 'M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z M9 22V12h6v10',
        'file' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z M14 2v6h6 M16 13H8 M16 17H8 M10 9H8',
        'users' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M23 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75',
        'map' => 'M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z',
        'clip' => 'M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2 M9 2h6a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z',
        'check' => 'M22 11.08V12a10 10 0 1 1-5.93-9.14 M22 4L12 14.01l-3-3',
        'trophy' => 'M8 21h8 M12 17v4 M7 4h10v5a5 5 0 0 1-10 0z M17 5h3v2a3 3 0 0 1-3 3 M7 5H4v2a3 3 0 0 0 3 3',
        'dollar' => 'M12 1v22 M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6',
        'flask' => 'M9 3h6 M10 3v6L4 20a1 1 0 0 0 .9 1.5h14.2A1 1 0 0 0 20 20l-6-11V3',
        'globe' => 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M2 12h20 M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20',
        'menu' => 'M3 12h18 M3 6h18 M3 18h18',
        'logout' => 'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4 M16 17l5-5-5-5 M21 12H9',
        'calendar' => 'M19 4H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z M16 2v4 M8 2v4 M3 10h18',
        'search' => 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z M21 21l-4.35-4.35',
        'plus' => 'M12 5v14 M5 12h14',
        'trash' => 'M3 6h18 M8 6V4h8v2 M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6',
        'edit' => 'M12 20h9 M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z',
        'printer' => 'M6 9V2h12v7 M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2 M6 14h12v8H6z',
        'alert' => 'M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z M12 9v4 M12 17h.01',
        'info' => 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M12 16v-4 M12 8h.01',
        'db' => 'M12 8c4.97 0 9-1.34 9-3s-4.03-3-9-3-9 1.34-9 3 4.03 3 9 3z M21 12c0 1.66-4 3-9 3s-9-1.34-9-3 M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5',
        'shield' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z',
        'refresh' => 'M23 4v6h-6 M1 20v-6h6 M3.51 9a9 9 0 0 1 14.85-3.36L23 10 M1 14l4.64 4.36A9 9 0 0 0 20.49 15',
        'x' => 'M18 6L6 18 M6 6l12 12',
        'card' => 'M21 4H3a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z M1 10h22',
        'list' => 'M8 6h13 M8 12h13 M8 18h13 M3 6h.01 M3 12h.01 M3 18h.01',
        'flag' => 'M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z M4 22v-7',
        'grip' => 'M9 5h.01 M9 12h.01 M9 19h.01 M15 5h.01 M15 12h.01 M15 19h.01',
        'arrow' => 'M5 12h14 M12 5l7 7-7 7',
    ];
    return '<svg class="ic" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . ($p[$n] ?? $p['info']) . '"/></svg>';
}
