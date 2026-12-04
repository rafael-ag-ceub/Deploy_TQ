<?php
/**
 * SGCP - Sistema de Gestão de Concursos Públicos (AAG Seleções)
 * Front Controller: toda requisição passa por aqui.
 * Rota:  index.php?r=controlador/acao   (ex.: index.php?r=candidato/novo)
 */
session_start();

define('ROOT', __DIR__);
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

require ROOT . '/app/core/helpers.php';
require ROOT . '/app/core/Config.php';
Config::load(require ROOT . '/config/config.php');
date_default_timezone_set(Config::get('timezone', 'America/Sao_Paulo'));

// Autoload: core, controllers e models (models agrupados por agregado)
spl_autoload_register(function ($class) {
    foreach (['core', 'controllers'] as $dir) {
        $f = ROOT . "/app/$dir/$class.php";
        if (is_file($f)) { require_once $f; return; }
    }
});
foreach (glob(ROOT . '/app/models/*.php') as $f) { require_once $f; }

App::run();
