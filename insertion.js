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


// Lina
