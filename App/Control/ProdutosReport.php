<?php

use JFast\Control\Page;
use JFast\Widgets\Dialog\Message;
use JFast\Database\Transaction;
use JFast\Widgets\Container\Panel;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

use Picqer\Barcode\BarcodeGeneratorHTML;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Writer;

/**
 * Relatório de vendas
 */
class ProdutosReport extends Page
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
        $template = $twig->load('produtos_report.html');

        // vetor de parâmetros para o template
        $replaces = array();

        // gerador Barcode em HTML
        $generator = new BarcodeGeneratorHTML();

        // gerador QRCode em SVG
        $renderer = new ImageRenderer(
            new RendererStyle(256),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);

        try {
            // inicia transação com o banco 'banco'
            Transaction::open('banco');

            $produtos = Produto::all();
            foreach ($produtos as $produto) {
                $produto->barcode = $generator->getBarcode($produto->id, $generator::TYPE_CODE_128, 5, 100);
                $produto->qrcode  = $writer->writeString($produto->id . ' ' . $produto->descricao);
            }
            $replaces['produtos'] = $produtos;

            Transaction::close(); // finaliza a transação
        } catch (Exception $e) {
            new Message('error', $e->getMessage());
            Transaction::rollback();
        }

        $content = $template->render($replaces);

        // cria um painél para conter o formulário
        $panel = new Panel('Produtos');
        $panel->add($content);
        parent::add($panel);
    }
}
