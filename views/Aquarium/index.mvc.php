{% extends "base.mvc.php" %}

{% block title %}Choix de l'aquarium{% endblock %}

{% block body %}

<link rel="stylesheet" href="/choixAquarium.css">

<h1>Bienvenue</h1>
<section class="aquariums">

    <a href="#" class="aquarium">  <!-- Ajouter les bons liens une fois les tableau de bord réaliser -->
        <div class="image-aquarium">
            <video autoplay loop muted playsinline aria-hidden="true">
                <source src="/videos/Aquarium1_V2.mp4" type="video/mp4">
            </video>
        </div>
        <h2>Aquarium 1</h2>
    </a>

    <a href="#" class="aquarium"> <!-- Ajouter les bons liens une fois les tableau de bord réaliser -->
        <div class="image-aquarium">
            <video autoplay loop muted playsinline aria-hidden="true">
                <source src="/videos/Aquarium2_V3.mp4" type="video/mp4">
            </video>
        </div>
        <h2>Aquarium 2</h2>
    </a>

</section>

{% endblock %}


<!-- Lina -->