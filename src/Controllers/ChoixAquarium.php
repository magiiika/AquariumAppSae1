<?php 

declare(strict_types=1);

namespace App\Controllers; 

use Framework\Controller; 
use Framework\Response; 

class ChoixAquarium extends Controller {

    public function index(): Response // Cette fonction permet de rajouter une autre URL derrière mon URL.
    {
        return $this->view("choixAquarium/choixAquarium.mvc.php"); 
    }
}

// Pour accéder à la page dans le navigateur, taper l'adresse : 
// http://aquarium_maj.test/choix-aquarium/index (Si nom majuscule, mettre tiret entre)