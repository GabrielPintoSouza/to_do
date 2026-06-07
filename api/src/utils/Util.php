<?php

namespace todo\utils;

use Exception;
use Slim\Psr7\Response;

class Util
{
    public static function handleException(Exception $e, Response $response): Response
    {
        $response->getBody()->write(json_encode([
            'error' => $e->getMessage()
        ]));

        $status = $e->getCode() <= 599 && $e->getCode() >= 400 ? $e->getCode() : 500;

        return $response->withStatus($status)
            ->withHeader('Content-Type', 'application/json');
    }
}
