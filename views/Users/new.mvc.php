{% extends "base.mvc.php" %}

{% block title %}Inscription{% endblock %}

{% block body %}

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h2>Créer un compte</h2>
            <p>Choisissez une adresse mail et un mot de passe.</p>
        </div>

        <form class="login-form" method="post" action="/users/create">
            <div class="form-group">
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" value="{{ user.email }}" required autocomplete="username" placeholder=" ">
                    <label for="email">Adresse mail</label>
                    <span class="focus-border"></span>
                </div>
                {% if errors.email %}
                    <span class="error-message show">{{ errors.email }}</span>
                {% endif %}
            </div>

            <div class="form-group">
                <div class="input-wrapper password-wrapper">
                    <input type="password" id="password" name="password" required autocomplete="new-password" placeholder=" ">
                    <label for="password">Mot de passe</label>
                    <span class="focus-border"></span>
                </div>
                {% if errors.password %}
                    <span class="error-message show">{{ errors.password }}</span>
                {% endif %}
            </div>

            <button type="submit" class="login-btn btn">
                <span class="btn-text">Créer un compte</span>
            </button>
        </form>
        <hr>
        <div class="signup-link">
            <p>Déjà un compte ? <a href="/login">Se connecter</a></p>
        </div>
    </div>
</div>

{% endblock %}