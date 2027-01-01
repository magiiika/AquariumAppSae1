<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repository\UserRepository;
use Framework\Controller;
use Framework\Response;
use App\Models\User;
// Récupère toutes les informations pour les dispatcher à la vue

class Users extends Controller
{
    public function __construct( // Fonction automatique avec les deux __ pour récupérer les informations de User Repository dès qu'il va dans le controller.
        private UserRepository $repository // Récupère ce qu'est UserRepository et le définit comme variable $repository pour qu'on puisse la réutiliser.
    ) {}

    public function index(): Response // Cette fonction affiche les utilisateurs de la bdd.
    {
        return $this->view("Users/index.mvc.php", [ // Taper d'abord le nom du fichier dans le controller, puis le nom de la fonction, donc index
            "users" => $this->repository->findAll(), // Comme un SELECT * FROM User 
        ]);
    }

    public function new(): Response // Cette fonction permet de préparer une place pour le nouvel utilisateur, on le stock dans le champ pour la vue
    {
        return $this->view("Users/new.mvc.php", [
            "user" => new User(), // C'est ce user qui est utilisé par le user.email dans l'inscription
            "errors" => [],
        ]);
    }

    public function create(): Response // Cette fonction permet de créer un nouvel utilisateur lorsque l'on a cliqué sur s'inscrire : vérifie la longueur du mdp, doublon, et créer un utilisateur si ok
    {
        $email = $this->request->post["email"] ?? ""; // On récupère ce qui a été tapé dans le champ, si c'est vide on met rien (évite d'afficher une erreur undefined)
        $password = $this->request->post["password"] ?? "";
        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { // Si ça n'est pas un email, alors $errors est relié aux emails (on génère le message d'erreur)
        $errors["email"] = "L'email n'est pas valide";
        }

        if (strlen($password) < 8) { // Si la longueur des caractères est inférieure à 8, on renvoie l'erreur indiquant que le mdp doit faire au moins 8 caractères
        $errors["password"] = "Le mot de passe doit faire au moins 8 caractères";
        }

        if (empty($errors["email"]) && $this->repository->findByEmail($email)) { // On vérifie s'il y a une erreur dans le mail, et s'il y en a une, c'est que le mail n'est pas valide puis on utilise findByEmail pour vérifier si l'email n'est pas déjà utilisé (INSCRIPTION)
        $errors["email"] = "Cet email est déjà utilisé";
        }

        $user = new User(); // pour la sécurité
        $user->setEmail($email); // les set servirons à vérifier ensuite s'il n'y a pase eu d'injection SQL (pas possible de créer un utilisateur dans tous les cas car pas de constructeur dans le user model, et permettra aussi à l'utilisateur de modifier plus tard son email
        
        if (!empty($errors)) { // Si erreur n'est pas vide, donc s'il y a des erreurs, on renvoie au new.mvc et donc on réaffiche la même page en affichant l'erreur pour que l'utilisateur le sache et en renvoyant $user pour que le mail soit prérempli 
        return $this->view("Users/new.mvc.php", [
            "user" => $user,
            "errors" => $errors,
        ]);
        }
        
        // C'est cette ligne qui fait l'inscription dans la bdd, essentielle 
        $user->setPassword(password_hash($password, PASSWORD_DEFAULT)) // Récupération du mdp tapé par le user, hashage du mot de passe
         ->addRoles("user"); // On ajoute le rôle user à l'objet user. Ça pourrait aussi être admin ajouté à l'objet user. 
        $this->repository->insert($user); // On demande au repository d'ajouter le nouvel utilisateur dans la bdd

        return $this->redirect("/login"); // L'utilisateur est renvoyé sur la page login
        }
}
