<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\Controller;
use Framework\Response;

class Insertion extends Controller
{
    public function index(): Response
    {
        return $this->view("Insertion/index.mvc.php");
    }
}

// lina page