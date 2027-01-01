const zoneDate = document.querySelector(".date-jour");
 const aujourdhui = new Date(); // new Date() récupère la date et l'heure de l'ordinateur

zoneDate.textContent = "Date : " + aujourdhui.toLocaleDateString("fr-FR"); 
// toLocaleDateString("fr-FR") l'écrit en fr : jour/mois/année
// textContent met ce texte dans le paragraphe

// Menu hanburger
const burger = document.querySelector(".burger");
const menu = document.querySelector(".menu");

burger.addEventListener("click", () => {
    const ouvert = menu.classList.toggle("ouvert");
    burger.setAttribute("aria-expanded", ouvert);
});

document.querySelectorAll("form").forEach((formulaire) => {
    formulaire.addEventListener("submit", (event) => {
        event.preventDefault();   // empêche la page de se recharger et preventDefault peremt de bloquer le rechargement de la page

        const message = formulaire.querySelector(".message");
        const champs = formulaire.querySelectorAll("input[type='number']");

        // pour les mesures : au moins une valeur doit être remplie
        let vide = champs.length > 0;
        champs.forEach((champ) => {   //forEach regarde les quatre champs de mesures un par un
            if (champ.value !== "") vide = false; //si ce champ n'est pas vide, alors le formulaire n'est pas vide
        });

        if (vide) {
            message.textContent = "Erreur : remplis au moins une mesure.";
            message.style.color = "#c00000";
        } else {
            message.textContent = "Saisie valide (pas encore enregistrée).";
            message.style.color = "#1b6e2c";
        }
    });
});


// Bouton choix aquariums menu 
const boutonAquarium = document.querySelector(".choix-aquarium");
const listeAquariums = document.querySelector(".liste-aquariums");

// ouvrir ou fermer la liste
boutonAquarium.addEventListener("click", () => {
    const ouvert = listeAquariums.classList.toggle("ouvert");
    boutonAquarium.setAttribute("aria-expanded", ouvert);
});

// choisir un aquarium
listeAquariums.querySelectorAll("button").forEach((bouton) => {
    bouton.addEventListener("click", () => {
        boutonAquarium.textContent = bouton.dataset.nom + " ▾";
        listeAquariums.classList.remove("ouvert");
        boutonAquarium.setAttribute("aria-expanded", false);
    });
});


// Mode Sombre/Clair 
const reglages = document.querySelector(".reglages");

// au chargement, on reprend le dernier choix
if (localStorage.getItem("mode") === "sombre") {
    document.body.classList.add("sombre");
    reglages.setAttribute("aria-pressed", true);
}

reglages.addEventListener("click", () => {
    const sombre = document.body.classList.toggle("sombre");
    reglages.setAttribute("aria-pressed", sombre);
    localStorage.setItem("mode", sombre ? "sombre" : "clair");
});



// Photo de profil (choix) 
const pp = document.querySelector(".pp img");
const choixPp = document.querySelector(".choix-pp");

// au chargement, on reprend la photo enregistrée
pp.src = localStorage.getItem("pp") || "/danio-renio.png";

// clic sur la photo : ouvrir ou fermer les choix
document.querySelector(".pp").addEventListener("click", () => {
    choixPp.classList.toggle("ouvert");
});

// clic sur un choix : changer la photo et l'enregistrer
choixPp.querySelectorAll("button").forEach((bouton) => {
    bouton.addEventListener("click", () => {
        pp.src = bouton.dataset.image;
        localStorage.setItem("pp", bouton.dataset.image);
        choixPp.classList.remove("ouvert");
    });
});

// Lina
