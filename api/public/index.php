<?php

use Slim\Factory\AppFactory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

define('ROOT_DIR', dirname(__DIR__));

//autoload
require_once ROOT_DIR . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(ROOT_DIR);
$dotenv->load();

//routers
$app = AppFactory::create();

$app->addRoutingMiddleware();

$production = filter_var($_ENV['PRODUCTION'] ?? true, FILTER_VALIDATE_BOOLEAN);
$debug = !$production;

$app->addErrorMiddleware($debug, true, true);

$app->get('/test', function (Request $request, Response $response, $args) {
    $response->getBody()->write('Test router: ' . $_ENV['DOT_ENV']);
    return $response;
});

$app->run();
