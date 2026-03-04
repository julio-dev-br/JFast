<?php

use JFast\Control\Page;
use JFast\Control\Action;
use JFast\Widgets\Form\Form;
use JFast\Widgets\Form\Entry;
use JFast\Widgets\Form\Password;
use JFast\Widgets\Wrapper\FormWrapper;
use JFast\Session\Session;
use JFast\Widgets\Dialog\Message;

class LoginForm extends Page
{
    private $form;

    public function __construct()
    {
        parent::__construct();

        $this->form = new FormWrapper(new Form('form_login'));
        $this->form->setTitle('Login');

        $login    = new Entry('login');
        $password = new Password('password');

        $this->form->addField('User', $login, 200);
        $this->form->addField('Senha', $password, 200);

        $this->form->addAction('Entrar', new Action([$this, 'onLogin']));

        parent::add($this->form);
    }

    public function onLogin()
    {
        $data = $this->form->getData();

        if ($data->login == 'admin' and $data->password == 'admin') {
            Session::setValue('logged', true);
            echo "<script>window.location = 'index.php'; </script>";
        } else {
            new Message('error', 'Dados de login inválidos');
        }
    }

    public function onLogout()
    {
        Session::setValue('logged', false);
        echo "<script>window.location = 'index.php'; </script>";
    }
}
