<?php

use JFast\Database\Criteria;
use JFast\Database\Record;
use JFast\Database\Repository;

class User extends Record
{
    const TABLENAME = 'usuario';


    public static function findByLogin($login)
    {
        $criteria = new Criteria;
        $criteria->add('login', '=', $login);

        $repository = new Repository('User');

        $users = $repository->load($criteria);
        
        if (count($users) > 0) {
            return $users[0];
        }
    }

    public function validatePassword($password) 
    {
        return ($this->password == hash('sha256', $password));
    }
}
