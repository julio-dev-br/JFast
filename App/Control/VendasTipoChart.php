<?php
use JFast\Control\Page;
use JFast\Widgets\Dialog\Message;
use JFast\Database\Transaction;
use JFast\Widgets\Container\Panel;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

/**
 * Vendas por tipo
 */
class VendasTipoChart extends Page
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
            $template = $twig->load('vendas_tipo.html');
        
        try
        {
            // inicia transação com o banco 'banco'
            Transaction::open('banco');
            $vendas = Venda::getVendasTipo();
            Transaction::close(); // finaliza a transação
        }
        catch (Exception $e)
        {
            new Message('error', $e->getMessage());
            Transaction::rollback();
        }
        
        // vetor de parâmetros para o template
        $replaces = array();
        $replaces['title'] = 'Vendas por tipo';
        $replaces['labels'] = json_encode(array_keys($vendas));
        $replaces['data']  = json_encode(array_values($vendas));
        
        $content = $template->render($replaces);
        
        // cria um painél para conter o formulário
        $panel = new Panel('Vendas/tipo');
        $panel->add($content);
        
        parent::add($panel);
    }
}
