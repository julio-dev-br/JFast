<?php
namespace JFast\Control;

interface ActionInterface
{
    public function setParameter($param, $value);
    public function serialize();
}