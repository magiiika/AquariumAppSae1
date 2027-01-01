{% extends "base.mvc.php" %}

{% block title %}Insertion des données{% endblock %}

{% block body %}

<link rel="stylesheet" href="/insertion.css">

<button type="button" class="burger" aria-label="Ouvrir le menu" aria-expanded="false">☰</button>
<nav class="menu" aria-label="Menu principal">
    <div class="profil">
        <button type="button" class="pp">
            <img src="/danio-renio.png" alt="Changer ma photo de profil">
        </button>

        <div class="choix-pp">
            <button type="button" data-image="/danio-renio.png"><img src="/danio-renio.png" alt="Danio renio"></button>
            <button type="button" data-image="/danio-galaxy.png"><img src="/danio-galaxy.png" alt="Danio galaxy"></button>
            <button type="button" data-image="/barbue-cerise.png"><img src="/barbue-cerise.png" alt="Barbu cerise"></button>
            <button type="button" data-image="/5crevette-amano.png"><img src="/5crevette-amano.png" alt="Crevette Amano"></button>
            <button type="button" data-image="/naritina.png"><img src="/naritina.png" alt="Escargot Neritina"></button>
        </div>

        <span>Utilisateur</span>
    </div>
    <button type="button" class="choix-aquarium" aria-expanded="false">Aquarium 1 ▾</button>
    <div class="liste-aquariums">
        <button type="button" data-nom="Aquarium 1">Aquarium 1</button>
        <button type="button" data-nom="Aquarium 2">Aquarium 2</button>
    </div>
    <a href="/insertion/index" aria-current="page">Insertion des données</a>
    <a href="#">Tableau de bord</a>
    <a href="#">Suivi et organisation</a>
    <button type="button" class="reglages" aria-label="Mode sombre" aria-pressed="false">⚙️</button>
</nav>
<main>
    <h1>Insertion des données</h1>
    <p class="date-jour"></p>
    <div class="haut">
        <form class="mesures">
            <h2>Mesures de l'eau</h2>
            <div class="carte">
                <label for="ph">pH</label>
                <input type="number" id="ph" name="ph" min="0" max="14" step="0.1">
            </div>
            <div class="carte">
                <label for="kh">KH (°dKH)</label>
                <input type="number" id="kh" name="kh" min="0" step="0.1">
            </div>
            <div class="carte">
                <label for="no2">NO₂⁻ (mg/L)</label>
                <input type="number" id="no2" name="no2" min="0" step="0.01">
            </div>
            <div class="carte">
                <label for="no3">NO₃⁻ (mg/L)</label>
                <input type="number" id="no3" name="no3" min="0" step="0.1">
            </div>
            <button type="submit">Rentrer les données</button>
            <p class="message" aria-live="polite"></p>
            <!-- aria-live="polite" fait lire le message par les lecteurs d'écran dès qu'il apparaît. -->
        </form>

        <form class="nourrissage">
            <h2>Nourrissage</h2>

            <label for="date">Date</label>
            <input type="date" id="date" name="date" required>

            <label>
                <input type="checkbox" name="nourri"> Aquarium nourri aujourd'hui ?
            </label>

            <label for="type">Type de nourriture</label>
            <input type="text" id="type" name="type" placeholder="ex : Sara">

            <label for="quantite">Quantité</label>
            <input type="text" id="quantite" name="quantite" placeholder="ex : une CàS">

            <button type="submit">Rentrer</button>
            <p class="message" aria-live="polite"></p>
        </form>
    </div>
    <form class="observation">
        <label for="observation">Observation</label>
        <textarea id="observation" name="observation" rows="5" required
            placeholder="ex : Sara danio renio est mort"></textarea>
        <button type="submit">Enregistrer</button>
        <p class="message" aria-live="polite"></p>
    </form>
</main>
<script src="/insertion.js"></script>
<!-- le / devant le fichier JavaScript veut dire « cherche à la racine du site -->
{% endblock %}

<!-- Lina -->