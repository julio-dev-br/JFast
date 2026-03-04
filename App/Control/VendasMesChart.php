<?php

use JFast\Control\Page;
use JFast\Widgets\Dialog\Message;
use JFast\Database\Transaction;
use JFast\Widgets\Container\Panel;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

/**
 * Vendas por mês
 */
class VendasMesChart extends Page
{
    /**
     * método construtor
     */
    public function __construct()
    {
        parent::__construct();

        $loader = new FilesystemLoader('App/Resources');
        $twig = new Environment($loader, [
            'cache' => 'App/Resources/cache',
        ]);
        $template = $twig->load('vendas_mes.html');

        try {
            // inicia transação com o banco 'banco'
            Transaction::open('banco');
            $vendas = Venda::getVendasMes();
            Transaction::close(); // finaliza a transação
        } catch (Exception $e) {
            new Message('error', $e->getMessage());
            Transaction::rollback();
        }

        // vetor de parâmetros para o template
        $replaces = array();
        $replaces['title'] = 'Vendas por mês';
        $replaces['labels'] = json_encode(array_keys($vendas));
        $replaces['data']  = json_encode(array_values($vendas));

        $content = $template->render($replaces);

        // cria um painél para conter o formulário
        $panel = new Panel('Vendas/mês');
        $panel->add($content);

        parent::add($panel);
    }
}
