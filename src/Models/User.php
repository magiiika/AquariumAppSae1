<?php

declare(strict_types=1);

namespace App\Models;

use Framework\Model; // Quand on parle de Model, se réfère au dossier du modèle du framework.

class User extends Model
{
    private string $email = "";
    private string $password = "";

    public function getEmail(): string // Sécurité et assurance : il faut passer par le getters pour récupérer l'adresse mail (protège aussi des erreurs)
    {
        return $this->email; // $this = Renvoie tout l'objet en entier, donc User. 
    }

    public function setEmail(string $email): self // Pour permettre à l'utilisateur de modifier son email à l'avenir via un menu dédié. 
    {
        $this->email = $email;
        return $this; // Les informations sont déjà modifiées et on va devoir le renvoyer dans la bdd.
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }
}