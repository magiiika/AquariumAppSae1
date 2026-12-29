<?php 

declare(strict_types=1);

namespace App\Controllers; 

use Framework\Controller; 
use Framework\Response; 

class Inscription extends Controller {

    public function index(): Response // Cette fonction permet de rajouter une autre URL derrière mon URL.
    {
        return $this->view("Inscription/inscription.mvc.php"); 
    }
}