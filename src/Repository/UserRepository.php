<?php

declare(strict_types=1);

namespace App\Repository;

use App\Models\User; // On récupère la classe (le moule) User crééé plus tôt dans le Model.
use Framework\Repository;
use PDO; // PDO = objet pour se connecter à une bdd

class UserRepository extends Repository // On hérite du Repository du framework
{
    protected string $associatedClass = User::class; // Protected : parent et enfant peuvent se parler, donc Repository peut voir ces informations. # private où seulement l'enfant peut les voir. Cette ligne est relative au bon fonctionnement du framework.

    public function findByEmail(string $email): User|false // Cette fonction est propre à User et plus spécifique donc pas dans le framework général
    {
        $conn = $this->database->getConnection();

        $stmt = $conn->prepare("SELECT * FROM user WHERE email = :email"); 
        $stmt->bindValue(":email", $email, PDO::PARAM_STR); // Protection contre les injections SQL.
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, User::class);

        return $stmt->fetch();
    }

    public function authenticate(string $email, string $password): User|false // Vérifie l'email et le mot de passe
    {
        $user = $this->findByEmail($email);

        if (!$user || !password_verify($password, $user->getPassword())) {
            return false;
        }

        return $user;
    }
}

