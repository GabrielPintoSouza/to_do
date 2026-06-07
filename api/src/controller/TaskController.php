<?php

namespace todo\controller;

use Exception;
use InvalidArgumentException;
use PDO;
use Slim\Psr7\Request;
use Slim\Psr7\Response;
use Slim\Routing\RouteContext;
use todo\repository\TaskRepository;
use todo\model\Task;
use todo\utils\Util;

class TaskController
{
    private TaskRepository $taskRepository;

    public function __construct(TaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function getAll(Request $request, Response $response): Response
    {
        try {
            $tasks = $this->taskRepository->getAll();

            $response->getBody()->write(json_encode($tasks));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (Exception $e) {
            return Util::handleException($e, $response);
        }
    }

    public function create(Request $request, Response $response): Response
    {
        try {
            $data = $request->getParsedBody();

            if (!$data)
                throw new InvalidArgumentException('Invalid request body', 400);

            $task = new Task($data['title'], $data['date'], $data['description']);
            $idTask = $this->taskRepository->create($task);
            $task->setId($idTask);

            $response->getBody()->write(json_encode($task));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (Exception $e) {
            return Util::handleException($e, $response);
        }
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        try {
            $idTask = (int) $args['id'];

            if (!$idTask || $idTask < 1)
                throw new InvalidArgumentException('Invalid arguments', 400);

            $result = $this->taskRepository->delete($idTask);

            if (!$result)
                throw new Exception('Delete task fails', 500);

            $response->getBody()->write(json_encode($result));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (Exception $e) {
            return Util::handleException($e, $response);
        }
    }

    public function update(Request $request, Response $response): Response
    {
        try {
            $data = $request->getParsedBody();

            if (!$data)
                throw new InvalidArgumentException('Invalid request body', 400);

            $result =  $this->taskRepository->update(new Task($data['title'], $data['date'], $data['description'], $data['id']));

            $response->getBody()->write(json_encode($result));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (Exception $e) {
            return Util::handleException($e, $response);
        }
    }

    public function check(Request $request, Response $response, array $args): Response
    {
        try {
            //$idTask = (int) RouteContext::fromRequest($request)->getRoute()->getArgument('id');

            //another way
            $idTask = (int) $args['id'];

            if (!$idTask || $idTask < 1)
                throw new InvalidArgumentException('Invalid arguments', 400);

            $result = $this->taskRepository->check($idTask);

            $response->getBody()->write(json_encode($result));

            if (!$result)
                throw new Exception('Check task fails', 500);

            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (Exception $e) {
            return Util::handleException($e, $response);
        }
    }
}
