const zoneDate = document.querySelector(".date-jour");
 const aujourdhui = new Date(); // new Date() récupère la date et l'heure de l'ordinateur

zoneDate.textContent = "Date : " + aujourdhui.toLocaleDateString("fr-FR"); 
// toLocaleDateString("fr-FR") l'écrit en fr : jour/mois/année
// textContent met ce texte dans le paragraphe

