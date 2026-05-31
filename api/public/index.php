<?php

use DI\Container;
use Slim\Factory\AppFactory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface;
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

//$app->setBasePath('/simple_projects/to_do/api/public'); //Its works!

$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();

$production = filter_var($_ENV['PRODUCTION'] ?? true, FILTER_VALIDATE_BOOLEAN);
$debug = !$production;

$app->addErrorMiddleware($debug, true, true);

// This CORS middleware will append the response header
// Access-Control-Allow-Methods with all allowed methods
$app->add(function (Request $request, RequestHandlerInterface $handler) use ($app): Response {
    if ($request->getMethod() === 'OPTIONS') {
        $response = $app->getResponseFactory()->createResponse();
    } else {
        $response = $handler->handle($request);
    }

    $response = $response
        ->withHeader('Access-Control-Allow-Credentials', 'true')
        ->withHeader('Access-Control-Allow-Origin', '*')
        ->withHeader('Access-Control-Allow-Headers', '*')
        ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS')
        ->withHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->withHeader('Pragma', 'no-cache');

    if (ob_get_contents()) {
        ob_clean();
    }

    return $response;
});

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

$app->post('/tasks', function (Request $request, Response $response, $args) {
    $taskController = new TaskController($this->get(PDO::class));

    $data = $request->getParsedBody();

    if (!$data) {
        $response->getBody()->write(json_encode([
            'error' => 'Body inválido'
        ]));

        return $response->withStatus(400)
            ->withHeader('Content-Type', 'application/json');
    }

    $task = $taskController->create($data);

    $response->getBody()->write(json_encode($task));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->put('/tasks', function (Request $request, Response $response, $args) {
    $taskController = new TaskController($this->get(PDO::class));

    $data = $request->getParsedBody();

    if (!$data) {
        $response->getBody()->write(json_encode([
            'error' => 'Body inválido'
        ]));

        return $response->withStatus(400)
            ->withHeader('Content-Type', 'application/json');
    }

    $task = $taskController->update($data);

    $response->getBody()->write(json_encode($task));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->patch('/tasks/check/{id}', function (Request $request, Response $response, $args){
    //To-do: Task check behavior
    $taskController = new TaskController($this->get(PDO::class));

    if (!$args) {
        $response->getBody()->write(json_encode([
            'error' => 'Invalid arguments.'
        ]));

        return $response->withStatus(400)
            ->withHeader('Content-Type', 'application/json');
    }

    $result = $taskController->check($args);

    $response->getBody()->write(json_encode($result));

    if(!$result)
        return $response->withHeader('Content-Type', 'application/json')->withStatus(500);

    return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
});

$app->delete('/tasks/{id}', function(Request $request, Response $response, $args){
    $taskController = new TaskController($this->get(PDO::class));

    if (!$args) {
        $response->getBody()->write(json_encode([
            'error' => 'Invalid arguments.'
        ]));

        return $response->withStatus(400)
            ->withHeader('Content-Type', 'application/json');
    }

    $result = $taskController->delete($args);

    $response->getBody()->write(json_encode($result));

    if(!$result)
        return $response->withHeader('Content-Type', 'application/json')->withStatus(500);

    return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
});

$app->run();
