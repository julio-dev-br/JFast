<?php
namespace JFast\Widgets\Container;

use JFast\Widgets\Base\Element;

/**
 * Empacota elementos em painel Bootstrap
 */
class Panel extends Element
{
    private $body;
    private $footer;
    
    /**
     * Constrói o painel
     */
    public function __construct($panel_title = NULL)
    {
        parent::__construct('div');
        $this->class = 'card card-primary card-outline mb-4';
        
        if ($panel_title)
        {
            $head = new Element('div');
            $head->class = 'card-header';
        
            $label = new Element('h4');
            $label->add($panel_title);
            
            $title = new Element('div');
            $title->class = 'card-title';
            $title->add( $label );
            $head->add($title);
            parent::add($head);
        }
        
        $this->body = new Element('div');
        $this->body->class = 'card-body';
        parent::add($this->body);
        
        $this->footer = new Element('div');
        $this->footer->{'class'} = 'card-footer';
        
    }
    
    /**
     * Adiciona conteúdo
     */
    public function add($content)
    {
        $this->body->add($content);
    }
    
    /**
     * Adiciona rodapé
     */
    public function addFooter($footer)
    {
        $this->footer->add( $footer );
        parent::add($this->footer);
    }
}
