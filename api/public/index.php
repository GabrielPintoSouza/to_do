<?php

use DI\Container;
use Slim\Factory\AppFactory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use todo\controller\TaskController;

define('ROOT_DIR', dirname(__DIR__));

//autoload
require_once ROOT_DIR . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(ROOT_DIR);
$dotenv->load();

//containers
$container = new Container();

$container->set(PDO::class, function () {
    $dsn = sprintf(
        "%s:host=%s;dbname=%s;charset=utf8mb4",
        $_ENV['DB_TYPE'],
        $_ENV['DB_HOST'],
        $_ENV['DB_NAME']
    );

    return new PDO(
        $dsn,
        $_ENV['DB_USER'],
        $_ENV['DB_PASSWORD'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
});

//app setup
AppFactory::setContainer($container);
$app = AppFactory::create();

$app->addRoutingMiddleware();

$production = filter_var($_ENV['PRODUCTION'] ?? true, FILTER_VALIDATE_BOOLEAN);
$debug = !$production;

$app->addErrorMiddleware($debug, true, true);

//routers
$app->get('/test', function (Request $request, Response $response, $args) {
    $response->getBody()->write('Test router: ' . $_ENV['DOT_ENV']);
    return $response;
});

$app->get('/tasks', function (Request $request, Response $response, $args) {
    $taskController = new TaskController($this->get(PDO::class));
    $tasks = $taskController->getAll();

    $response->getBody()->write(json_encode($tasks));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->run();
