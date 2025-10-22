<?php
$html = <<<EOF
<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>{$title}</title>
        <meta charset="utf-8">
    </head>
    <body>
        <h1>{$title}</h1>
        {$content}
    </body>
</html>
EOF;

echo $html;