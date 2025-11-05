<?php
$html = <<<EOF
<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>{$title}</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="skin/screen.css">
    </head>
    <body>
        <nav class="menu">
          <ul>
            <li><a href={}>Acceuil</a></li>
            <li><a href={}>Mes Animaux</a></li>
            <li><a href={}>Nouvel animal</a></li>
          </ul>
        </nav>
        <h1>{$title}</h1>
        {$content}
    </body>
</html>
EOF;

echo $html;