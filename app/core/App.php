<?php
/** Roteador: index.php?r=controlador/acao  ->  ControladorController::acao() */
class App
{
    static function run()
    {
        try {
            Db::boot();
        } catch (Throwable $e) {
            http_response_code(500);
            echo '<pre style="padding:20px;font:14px monospace">Erro ao iniciar o banco: ' . e($e->getMessage()) . "\n\nUse 'driver' => 'json' em config/config.php para rodar sem MySQL.</pre>";
            return;
        }

        $r = trim(get('r', 'dashboard/index'), '/');
        $parts = explode('/', $r);
        $c = preg_replace('/[^a-z]/', '', strtolower($parts[0] ?: 'dashboard'));
        $a = preg_replace('/[^a-z0-9]/', '', strtolower($parts[1] ?? 'index')) ?: 'index';
        $class = ucfirst($c) . 'Controller';

        $ok = class_exists($class) && method_exists($class, $a)
            && (new ReflectionMethod($class, $a))->isPublic()
            && (new ReflectionMethod($class, $a))->getDeclaringClass()->getName() === $class;

        if (!$ok) {
            http_response_code(404);
            (new ErroController())->naoEncontrado();
            return;
        }
        try {
            (new $class())->$a();
        } catch (Throwable $e) {
            Flash::add('danger', 'Não foi possível concluir a operação: ' . $e->getMessage());
            $back = $_SERVER['HTTP_REFERER'] ?? url('dashboard/index');
            header('Location: ' . $back);
        }
    }
}
