<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repository\UserRepository;
use Framework\Controller;
use Framework\Response;

class Login extends Controller
{
    public function __construct(
        private UserRepository $userRepository
    )
    {
    }

    public function index(): Response // Fonction qui permet de se connecter
    {
        if ($this->session->get("user")) {
            $this->response->redirect("/"); // Page accueil comme c'est un slash
            return $this->response;
        }

        if ($this->session->get("error")) {
            $error = $this->session->get("error");
            $this->session->remove("error");
            return $this->view("Login/index.mvc.php", ["error" => $error]);
        }
        
        return $this->view("Login/index.mvc.php", ["error" => null]);
    }

    public function check(): Response
    {
        $email = $this->request->post["email"];
        $password = $this->request->post["password"];

        // Here you would typically check the credentials against a database
        if ($user = $this->userRepository->authenticate($email, $password)) {
            session_regenerate_id(true); // Cette commande regénère la session si quelqu'un se connecte 
            $this->session->set("user", $user);
            $this->response->redirect("/");
            return $this->response;;
        } else {
            $this->session->set("error", "Invalid email or password");
            $this->response->redirect("/login",);
            return $this->response;
        }
    }

    public function logout(): Response
    {
        $this->session->remove("user");
        session_regenerate_id(true); // Cette commande regénère la session si quelqu'un se déconnecte 

        $this->response->redirect("/");
        return $this->response;
    }
}

/* 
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
*/ 