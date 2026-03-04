<?php

$location = "http://localhost/JFast/rest.php";

$parameters           = [];
$parameters['class']  = "PessoaServices";
$parameters['method'] = "getData";
$parameters['id']     = 3;

$url = $location . '?' . http_build_query($parameters);

var_dump(json_decode(file_get_contents($url)));
