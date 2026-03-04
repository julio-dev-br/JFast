<?php

use JFast\Control\Page;
use JFast\Widgets\Container\Panel;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class CardContadores extends Page
{
    public function __construct()
    {
        parent::__construct();

        $loader = new FilesystemLoader('App/Resources');
        $twig = new Environment($loader, [
            'cache' => 'App/Resources/cache',
        ]);
        $template = $twig->load('card_contadores.html');

        $replaces = [];
        $replaces['pedido_total']  = '150';
        $replaces['pedido_title']  = 'Novos Pedidos';

        $replaces['rejeicao_percentual']  = '53';
        $replaces['rejeicao_title']       = 'Taxa de Rejeição';

        $replaces['usuario_total']  = '44';
        $replaces['usuario_title']  = 'Registros de Usuário';

        $replaces['visitante_total']  = '65';
        $replaces['visitante_title']  = 'Visitantes Únicos';

        $content = $template->render($replaces);

        // cria um painél para conter o formulário
        $panel = new Panel('Contadores');
        $panel->add($content);

        parent::add($panel);
    }
}
