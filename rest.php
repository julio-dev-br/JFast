<?php
// Header
header('Content-Type: application/json; charset=utf-8');

// App
require_once 'Lib/JFast/Core/ClassLoader.php';
$al = new JFast\Core\ClassLoader;
$al->addNamespace('JFast', 'Lib/JFast');
$al->register();

// Lib
require_once 'Lib/JFast/Core/AppLoader.php';
$al = new JFast\Core\AppLoader;
$al->addDirectory('App/Control');
$al->addDirectory('App/Model');
$al->addDirectory('App/Services');
$al->register();

// Rest
class JFastRestServer
{
    public static function run($request)
    {
        $class  = isset($request['class'])  ? $request['class']  : '';
        $method = isset($request['method']) ? $request['method'] : '';

        try {

            if (class_exists($class)) {

                if (method_exists($class, $method)) {
                    $response = call_user_func([$class, $method], $request);

                    return json_encode([
                        'status' => 'success',
                        'data'   =>  $response
                    ]);
                } else {
                    return json_encode([
                        'status' => 'error',
                        'data'   =>  "Método {$method} não encontrado!"
                    ]);
                }
            } else {
                return json_encode([
                    'status' => 'error',
                    'data'   =>  "Classe {$class} não encontrada!"
                ]);
            }
        } catch (Exception $e) {
            return json_encode([
                'status' => 'error',
                'data'   =>  $e->getMessage()
            ]);
        }
    }
}

print JFastRestServer::run($_REQUEST);
