<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repository\UserRepository;
use Framework\Controller;
use Framework\Response;
// Récupère toutes les informations pour les dispatcher à la vue

class Users extends Controller
{
    public function __construct( // Fonction automatique avec les deux __ pour récupérer les informations de User Repository dès qu'il va dans le controller.
        private UserRepository $repository // Récupère ce qu'est UserRepository et le définit comme variable $repository pour qu'on puisse la réutiliser.
    ) {}

    public function index(): Response
    {
        return $this->view("Users/index.mvc.php", [
            "users" => $this->repository->findAll(), // Comme un SELECT * FROM User 
        ]);
    }
}