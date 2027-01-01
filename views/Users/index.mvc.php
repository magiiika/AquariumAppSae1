{% extends "base.mvc.php" %}

{% block title %}Utilisateurs{% endblock %}

{% block body %}

<h1>Utilisateurs</h1>

{% for user in users %}
    <p>{{ user.id }} - {{ user.email }}</p>
{% endfor %}

{% endblock %}