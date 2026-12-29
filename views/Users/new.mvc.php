{% extends "base.mvc.php" %}

{% block title %}Inscription{% endblock %}

{% block body %}

<h1>Inscription</h1>

<form method="post" action="/users/create"> <!-- Le formulaire en méthode POST renvoie sur la page /users/create lorsque l'on clique sur s'inscrire. Le routeur a déjà créé automatiquement avec framework la route users/create. La fonction create est ensuite exécutée et récupère tout

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ user.email }}"> <!-- Le value retient le mail si l'utilisateur a mal tapé son mdp -->

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password">

    <button>S'inscrire</button>

</form>

{% endblock %}