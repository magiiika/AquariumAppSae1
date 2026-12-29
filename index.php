<?php

$motDePasse = "secret123";

$hash = password_hash($motDePasse, PASSWORD_DEFAULT); // Le hashage changera à chaque rafraîchissement et commencera toujours par $2y$10$. Cela permet aussi d'avoir des comptes différents qui possèdent le même mdp.
echo "Haché : " . $hash . "<br>";

if (password_verify("secret123", $hash)) { // Si le mdp est identique au hashage = bon, sinon mauvais
    echo "Bon mot de passe : OK<br>";
}

if (!password_verify("mauvais", $hash)) {
    echo "Mauvais mot de passe : refusé";
}