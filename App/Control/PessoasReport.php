<?php
use JFast\Control\Page;
use JFast\Database\Transaction;
use JFast\Widgets\Dialog\Message;
use JFast\Widgets\Container\Panel;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class PessoasReport extends Page
{
    public function __construct()
    {
        parent::__construct();
        $content = '';

        $loader = new FilesystemLoader('App/Resources');
        $twig = new Environment($loader, [
            'cache' => 'App/Resources/cache',
        ]);
        $template = $twig->load('pessoas_report.html');

        try {
            Transaction::open('banco');
            $all = ViewSaldoPessoa::all();
            Transaction::close();
        } catch (Exception $e) {
            new Message('error', $e->getMessage());
            Transaction::rollback();
        }

        $replaces = [];
        $replaces['pessoas']  = $all;
        $content = $template->render($replaces);

        $panel = new Panel('Pessoas');
        $panel->add($content);

        parent::add($panel);
    }
}
