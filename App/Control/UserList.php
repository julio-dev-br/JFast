<?php

use JFast\Control\Action;
use JFast\Control\Page;
use JFast\Database\Criteria;
use JFast\Database\Repository;
use JFast\Database\Transaction;
use JFast\Widgets\Container\VBox;
use JFast\Widgets\Datagrid\Datagrid;
use JFast\Widgets\Datagrid\DatagridColumn;
use JFast\Widgets\Datagrid\PageNavigation;
use JFast\Widgets\Dialog\Message;
use JFast\Widgets\Dialog\Question;
use JFast\Widgets\Form\Entry;
use JFast\Widgets\Form\Form;
use JFast\Widgets\Wrapper\DatagridWrapper;
use JFast\Widgets\Wrapper\FormWrapper;

/**
 * Listagem de Users
 */
class UserList extends Page
{
    private $form;     // formulário de buscas
    private $datagrid; // listagem
    private $loaded;

    /**
     * Construtor da página
     */
    public function __construct()
    {
        parent::__construct();
        // instancia um formulário
        $this->form = new FormWrapper(new Form('form_busca_pessoas'));
        $this->form->setTitle('Usuários');

        // cria os campos do formulário
        $title = new Entry('name');

        $this->form->addField('Nome', $title, 300);
        $this->form->addAction('Buscar', new Action(array($this, 'onReload')));
        $this->form->addAction('Novo', new Action(array(new UserForm, 'onEdit')));

        // instancia objeto Datagrid
        $this->datagrid = new DatagridWrapper(new Datagrid);

        // instancia as colunas da Datagrid
        $codigo   = new DatagridColumn('id',    'Código', 'right', 50);
        $name     = new DatagridColumn('name',  'Nome', 'left', null);

        // adiciona as colunas à Datagrid
        $this->datagrid->addColumn($codigo);
        $this->datagrid->addColumn($name);

        $this->datagrid->addAction('Editar',  new Action([new UserForm, 'onEdit']), 'id', 'fa fa-edit fa-lg blue');
        $this->datagrid->addAction('Excluir', new Action([$this, 'onDelete']),          'id', 'fa fa-trash fa-lg red');

        $this->pagenav = new PageNavigation;
        $this->pagenav->setAction(new Action(array($this, 'onReload')));

        // monta a página através de uma caixa
        $box = new VBox;
        $box->style = 'display:block';
        $box->add($this->form);
        $box->add($this->datagrid);
        $box->add($this->pagenav);

        parent::add($box);
    }

    /**
     * Carrega a Datagrid com os objetos do banco de dados
     */
    public function onReload($param)
    {
        Transaction::open('banco'); // inicia transação com o BD
        $repository = new Repository('User');

        // obtém os dados do formulário de buscas
        $dados = $this->form->getData();

        // cria um critério de seleção de dados
        $criteria = new Criteria;

        // verifica se o usuário preencheu o formulário
        if ($dados->name) {
            // filtra pelo name
            $criteria->add('name', 'like', "%{$dados->name}%");
        }

        // carrega os produtos que satisfazem o critério
        $count   = $repository->count($criteria);

        $criteria->setProperty('order', 'id');
        $criteria->setProperty('limit', 10);
        $criteria->setProperty('offset', isset($param['offset']) ? (int) $param['offset'] : 0);
        $pessoas = $repository->load($criteria);

        $this->datagrid->clear();
        if ($pessoas) {
            foreach ($pessoas as $pessoa) {
                // adiciona o objeto na Datagrid
                $this->datagrid->addItem($pessoa);
            }
        }

        $this->pagenav->setTotalRecords($count);
        $this->pagenav->setCurrentPage(isset($param['page']) ? (int) $param['page'] : 1);

        // finaliza a transação
        Transaction::close();
        $this->loaded = true;
    }

    /**
     * Pergunta sobre a exclusão de registro
     */
    public function onDelete($param)
    {
        $key = $param['key']; // obtém o parâmetro $key
        $action1 = new Action(array($this, 'Delete'));
        $action1->setParameter('key', $key);

        new Question('Deseja realmente excluir o registro?', $action1);
    }

    /**
     * Exclui um registro
     */
    public function Delete($param)
    {
        try {
            $key = $param['key']; // obtém a chave
            Transaction::open('banco'); // inicia transação com o banco 'banco'
            $cidade = new User($key); // instancia objeto Cidade
            $cidade->delete(); // deleta objeto do banco de dados
            Transaction::close(); // finaliza a transação
            $this->onReload($param); // recarrega a datagrid
            new Message('info', "Registro excluído com sucesso");
        } catch (Exception $e) {
            new Message('error', $e->getMessage());
        }
    }

    /**
     * Exibe a página
     */
    public function show()
    {
        // se a listagem ainda não foi carregada
        if (!$this->loaded) {
            $this->onReload($_GET);
        }
        parent::show();
    }
}
