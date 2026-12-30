<?php

declare(strict_types=1);

namespace App\Middleware;

use Framework\Middleware\MiddlewareInterface;
use Framework\Middleware\RequestHandlerInterface;
use Framework\Request;
use Framework\Response;

class AuthMiddleware implements MiddlewareInterface
{
    public function __construct(private Response $response)
    {
    }

    public function process(Request $request, RequestHandlerInterface $next): Response
    {
        if (!isset($_SESSION["user_id"])) {
            $this->response->redirect("/users/login");
            return $this->response;
        }

        return $next->handle($request);
    }
}