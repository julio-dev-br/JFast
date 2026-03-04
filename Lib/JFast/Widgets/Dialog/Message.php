<?php

namespace JFast\Widgets\Dialog;

use JFast\Widgets\Base\Element;

/**
 * Exibe mensagens ao usuário
 */
class Message
{
    /**
     * Instancia a mensagem
     * @param $type      = tipo de mensagem (info, error)
     * @param $message = mensagem ao usuário
     */
    public function __construct($type, $message)
    {
        $div = new Element('div');
        if ($type == 'info') {
            $div->class = 'alert alert-info';
        } else if ($type == 'error') {
            $div->class = 'alert alert-danger';
        } else if ($type == 'warning') {
            $div->class = 'alert alert-warning';
        }
        $div->add($message);
        $div->show();
    }
}
