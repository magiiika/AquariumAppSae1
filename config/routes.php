<?php

$router = new Framework\Router();
// Pages publiques (sans connexion)
$router->add("/aquarium/index", ["controller" => "aquarium", "action" => "index"]);
$router->add("/insertion/index", ["controller" => "insertion", "action" => "index"]); // provisoire : à protéger quand la connexion marchera
// Comme on n'a pas encore de base, j'ai ouvert /aquarium/index et /insertion/index sans connexion. 
// La route d'insertion on la retirera quand la connexion marchera.

// LINA

$router->add("/login", ["controller" => "login", "action" => "index"]);
$router->add("/login/check", ["controller" => "login", "action" => "check", "method"=>"post"]);
$router->add("/{controller}/{id:\d+}/destroy", ["action" => "destroy", "method"=>"post", "middleware" => "login"]);
$router->add("/{controller}/{id:\d+}/{action}", ["middleware" => "login"]);
$router->add("/{controller}/{action}", ["middleware" => "login"]    );

$router->add("/", ["controller" => "home", "action" => "index"]);

return $router;