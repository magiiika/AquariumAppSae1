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
        ]);
    }

    public function create(): Response // Cette fonction permet de créer un nouvel utilisateur lorsque l'on a cliqué sur s'inscrire
    {
        $email = $this->request->post["email"] ?? ""; // On récupère ce qui a été tapé dans le champ, si c'est vide on met rien (évite d'afficher une erreur undefined)
        $password = $this->request->post["password"] ?? "";

        $user = new User(); // pour la sécurité
        $user->setEmail($email) // les set servirons à vérifier ensuite s'il n'y a pase eu d'injection SQL (pas possible de créer un utilisateur dans tous les cas car pas de constructeur dans le user model, et permettra aussi à l'utilisateur de modifier plus tard son email
            ->setPassword(password_hash($password, PASSWORD_DEFAULT));

        $this->repository->insert($user); // On demande au repository d'ajouter le nouvel utilisateur dans la bdd

        return $this->redirect("/users/index"); // On renvoie l'utilisateur sur cette page /users/index pour avoir une visibilité directe sur la bdd
    }

    public function login(): Response // Cette fonction envoie juste sur la vue 
    {
        return $this->view("Users/login.mvc.php", [
            "error" => "",
        ]);
    }

    public function authenticate(): Response // Cette fonction permet de s'authentifier
    {
        $email = trim($this->request->post["email"] ?? ""); // trim enlève les espaces avant et après l'email (nettoie)
        $password = $this->request->post["password"] ?? "";

        $user = $this->repository->findByEmail($email); // Va chercher si un utilisateur existe avec findByEmail (s'il ne trouve rien, user sera faux)

        if ($user && password_verify($password, $user->getPassword())) { // Si user existe. On vérifie qu'on a utilisé le bon mdp avec password_verify (qui est propre à PHP) avec le déhashage. 
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user->getId(); // Si la personne arrive à se connecter, on le stock dans la session
            $_SESSION["user_email"] = $user->getEmail();

            return $this->redirect("/");
        }

        return $this->view("Users/login.mvc.php", [ // On retourne à la vue users/login avec un message d'erreur
            "error" => "Email ou mot de passe incorrect",
        ]);
    }

    public function logout(): Response
    {
        $_SESSION = [];
        session_destroy();

        return $this->redirect("/");
    }
}
