<?php
class ErroController extends Controller
{
    protected $layout = 'bare';
    protected $publico = true;
    function naoEncontrado() { $this->render('erro', ['titulo' => 'Página não encontrada']); }
}
