<?php

use JFast\Database\Transaction;

class PessoaServices
{
    public static function getData($request)
    {
        $id_pessoa = $request['id'];

        Transaction::open('banco');

        $pessoa = Pessoa::find($id_pessoa);
        if ($pessoa) {
            $pessoa_array = $pessoa->toArray();
        } else {
            throw new Exception("Pessoa de código {$id_pessoa} não encontrada!");
        }
        
        Transaction::close();

        return $pessoa_array;
    }
}
