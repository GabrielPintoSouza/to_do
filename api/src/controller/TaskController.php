<?php

namespace todo\controller;

use Exception;
use PDO;
use Slim\Psr7\Request;
use Slim\Psr7\Response;
use Slim\Routing\RouteContext;
use todo\repository\TaskRepository;
use todo\model\Task;

class TaskController
{
    private TaskRepository $taskRepository;

    public function __construct(TaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function getAll(Request $request, Response $response): Response
    {
        $tasks = $this->taskRepository->getAll();

        $response->getBody()->write(json_encode($tasks));
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function create(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        if (!$data) {
            $response->getBody()->write(json_encode([
                'error' => 'Body inválido'
            ]));

            return $response->withStatus(400)
                ->withHeader('Content-Type', 'application/json');
        }

        $task = new Task($data['title'], $data['date'], $data['description']);
        $idTask = $this->taskRepository->create($task);
        $task->setId($idTask);

        $response->getBody()->write(json_encode($task));
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $idTask = (int) $args['id'];

        if (!$idTask || $idTask < 1) {
            $response->getBody()->write(json_encode([
                'error' => 'Invalid arguments.'
            ]));

            return $response->withStatus(400)
                ->withHeader('Content-Type', 'application/json');
        }

        $result = $this->taskRepository->delete($idTask);

        $response->getBody()->write(json_encode($result));

        if (!$result)
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500);

        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function update(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        if (!$data) {
            $response->getBody()->write(json_encode([
                'error' => 'Body inválido'
            ]));

            return $response->withStatus(400)
                ->withHeader('Content-Type', 'application/json');
        }

        $result =  $this->taskRepository->update(new Task($data['title'], $data['date'], $data['description'], $data['id']));

        $response->getBody()->write(json_encode($result));
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function check(Request $request, Response $response, array $args): Response
    {
        //$idTask = (int) RouteContext::fromRequest($request)->getRoute()->getArgument('id');

        //another way
        $idTask = (int) $args['id'];

        if (!$idTask || $idTask < 1) {
            $response->getBody()->write(json_encode([
                'error' => 'Invalid arguments.'
            ]));

            return $response->withStatus(400)
                ->withHeader('Content-Type', 'application/json');
        }

        $result = $this->taskRepository->check($idTask);

        $response->getBody()->write(json_encode($result));

        if (!$result)
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500);

        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }
}
