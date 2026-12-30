<?php

declare(strict_types=1);

namespace App\Controllers; // dossier de la classe 

use Framework\Controller; //classe fournit par le framework, que on va utiliser 
use Framework\Response;  //classe fournit par le framework, que on va utiliser 

class Aquarium extends Controller //Ma classe hérite du contrôleur du framework; c'est de là que vient view().Le nom de la classe doit être le même que celui du fichier.
{
    public function index(): Response  //Méthode qui renvoie une réponse → index() demande d'afficher la vue Aquarium/index.mvc.php
    {
        return $this->view("Aquarium/index.mvc.php"); //affiche cette vue 
    }
}

// lina page