{% extends "base.mvc.php" %}

{% block title %}Connexion{% endblock %}

{% block body %}

<h1>Connexion</h1>

{% if error %}
    <p style="color: red">{{ error }}</p>
{% endif %}

<form method="post" action="/users/authenticate">

    <label for="email">Email</label>
    <input type="email" id="email" name="email">

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password">

    <button>Se connecter</button>

</form>

{% endblock %}