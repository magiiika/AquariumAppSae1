<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\Controller;
use Framework\Response;

class Aquarium extends Controller //Ma classe hérite du contrôleur du framework; c'est de là que vient view().Le nom de la classe doit être le même que celui du fichier.
{
    public function index(): Response  //index() demande d'afficher la vue Aquarium/index.mvc.php
    {
        return $this->view("Aquarium/index.mvc.php");
    }
}

// lina page