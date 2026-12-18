<?php 

declare(strict_types=1);

namespace App\Controllers; 

use Framework\Controller; 
use Framework\Response; 

class Connexion extends Controller {

    public function connexion(): Response // Cette fonction permet de rajouter une autre URL derrière mon URL.
    {
        return $this->view("Connexion/connexion.mvc.php"); 
    }
}

