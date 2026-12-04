<?php
class View
{
    static function render($view, $data = [])
    {
        extract($data);
        ob_start();
        include ROOT . "/app/views/$view.php";
        return ob_get_clean();
    }

    static function show($view, $data, $layout)
    {
        $content = self::render($view, $data);
        $avisoPerfil = $data['avisoPerfil'] ?? '';
        $titulo = $data['titulo'] ?? '';
        include ROOT . "/app/views/layouts/$layout.php";
    }
}
