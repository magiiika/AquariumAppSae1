{% extends "base.mvc.php" %}

{% block title %}Connexion{% endblock %}

{% block body %}

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h2>Se connecter</h2>
        </div>

        <form class="login-form" method="post" action="/login/check">
            <div class="form-group">
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" required autocomplete="username" placeholder=" ">
                    <label for="email">Adresse mail</label>
                    <span class="focus-border"></span>
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrapper password-wrapper">
                    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder=" ">
                    <label for="password">Mot de passe</label>
                    <span class="focus-border"></span>
                </div>
                {% if error %}
                    <span class="error-message show">{{ error }}</span>
                {% endif %}
            </div>

            <button type="submit" class="login-btn btn">
                <span class="btn-text">Se connecter</span>
            </button>
        </form>
        <hr>
        <div class="signup-link">
            <p>Pas de compte ? <a href="/users/new">Inscription</a></p>
        </div>
    </div>
</div>

{% endblock %}