<?php

declare(strict_types=1);

namespace App\Models;

use Framework\Model; // Quand on parle de Model, se réfère au dossier du modèle du framework.

class User extends Model
{
    private string $email = "";
    private string $password = "";
    private string $roles = "";

    public function validate(): bool // Pour la gestion des erreurs si on loupe quelque chose dans la table : on valide qu'il y ait bien un mail, un mdp et un rôle dans l'utilisateur, sinon on renvoie une erreur.
    {
        if (empty($this->email)) {
            $this->addError("email", "Email is required");
        }

        if (empty($this->password)) {
            $this->addError("password", "Password is required");
        }

        if (empty($this->roles)) {
            $this->addError("roles", "Role is required");
        }

        return count($this->errors) === 0;
    }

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

    // Les rôles sous forme de texte, comme dans la base : "user,admin"
    public function getRoles(): string
    {
        return $this->roles;
    }

    // Les rôles sous forme de liste : ["user", "admin"]
    public function getRolesList(): array
    {
        if ($this->roles === "") {
            return [];
        }
        return explode(",", $this->roles);
    }

    // Ajouter un rôle
    public function addRoles(string $role): self
    {
        $list = $this->getRolesList();

        if (!in_array($role, $list)) {
            $list[] = $role;
        }

        $this->roles = implode(",", $list);
        return $this;
    }

    // Vérifier si l'utilisateur a un rôle
    public function hasRole(string $role): bool
    {
        return in_array($role, $this->getRolesList());
    }
}