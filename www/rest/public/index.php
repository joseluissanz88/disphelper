<?php

error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    if (error_reporting() & $severity) {
        throw new \ErrorException($message, 0, $severity, $file, $line);
    }
});

use \Psr\Http\Message\ServerRequestInterface as Request;
use \Psr\Http\Message\ResponseInterface as Response;

require_once __DIR__ . '/../vendor/autoload.php';
$config = require_once __DIR__ . '/../src/settings.php';
$app = new \Slim\App($config);
$container = $app->getContainer();

$app->options('/{routes:.+}', function ($request, $response, $args) {
    return $response;
});

$app->add(function ($req, $res, $next) {
    $response = $next($req, $res);
    $origin="*";
    if (isset($_SERVER['HTTP_ORIGIN'])===TRUE) {
        
        $origin=$_SERVER['HTTP_ORIGIN'];
        
    }
    
    return $response
                    ->withHeader('Access-Control-Allow-Origin', $origin)
                    ->withHeader('Access-Control-Allow-Headers', 'X-Requested-With, Content-Type, Accept, Origin, Authorization')
                    ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, PATCH, OPTIONS');
});



/*
  $container['errorHandler'] = function ($c) {
  return function ($request, $response, $exception) use ($c) {
  return $response->withStatus(500)
  ->withHeader('Content-Type', 'text/html')
  ->write('Something went wrong!');
  };
  };
 */
$container['notFoundHandler'] = function ($c) {
    return function ($request, $response) use ($c) {
        return $response->withStatus(404)
                        ->withHeader('Content-Type', 'text/html')
                        ->write('Page not found');
    };
};
/*
  $container['phpErrorHandler'] = function ($c) {
  return function ($request, $response, $error) use ($c) {
  return $response->withStatus(500)
  ->withHeader('Content-Type', 'text/html')
  ->write('Something went wrong!');
  };
  };
 */


require_once __DIR__ . '/../src/dependencies.php';
require_once __DIR__ . '/../src/routes.php';
require_once __DIR__ . '/../src/autoload.php';
$app->map(['GET', 'POST', 'PUT', 'DELETE', 'PATCH'], '/{routes:.+}', function($req, $res) {
    $handler = $this->notFoundHandler; // handle using the default Slim page not found handler
    return $handler($req, $res);
});
$app->run();
