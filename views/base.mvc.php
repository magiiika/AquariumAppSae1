 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
     <link rel="icon" type="image/ico" sizes="32x32" href="/favicon.ico">
     <!--<link rel="stylesheet" href="/example.css">-->
     <title>{% yield title %}</title>
 </head>

 <body>

     <a href="/">Accueil</a> |

     <?php if (isset($_SESSION["user_email"])): ?>
         Bonjour <?= htmlspecialchars($_SESSION["user_email"]) ?> |
         <a href="/users/logout">Déconnexion</a>
     <?php else: ?>
         <a href="/users/new">Inscription</a> |
         <a href="/users/login">Connexion</a>
     <?php endif ?>

     {% yield body %}

 </body>

 </html>