 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="/connexion.css">
     <link rel="icon" type="image/ico" sizes="32x32" href="/favicon.ico">
     <!--<link rel="stylesheet" href="/example.css">-->
     <title>{% yield title %}</title>
 </head>

 <body>

     <nav class="main-nav">
         <a href="/">Accueil</a>

         <?php if (isset($_SESSION["user"])): ?>
             <span>Bonjour <?= htmlspecialchars($_SESSION["user"]->getEmail()) ?></span>
             <a href="/login/logout">Déconnexion</a>
         <?php else: ?>
             <a href="/users/new">Inscription</a>
             <a href="/login">Connexion</a>
         <?php endif ?>
     </nav>

     {% yield body %}

 </body>

 </html>