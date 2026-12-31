<?php

$router = new Framework\Router();
$router->add("/users/index", ["controller" => "users", "action" => "index", "middleware" => "login"]);
$router->add("/login", ["controller" => "login", "action" => "index"]);
$router->add("/login/check", ["controller" => "login", "action" => "check", "method"=>"post"]);
$router->add("/{controller}/{id:\d+}/destroy", ["action" => "destroy", "method"=>"post"]); //, "middleware" => "login"]);
$router->add("/{controller}/{id:\d+}/{action}"); //, ["middleware" => "login"]);
$router->add("/{controller}/{action}");//, ["middleware" => "login"]    );

$router->add("/", ["controller" => "home", "action" => "index"]);

return $router;

// S'il y a un admin dans le lien avant le /login, je devrais faire un middleware