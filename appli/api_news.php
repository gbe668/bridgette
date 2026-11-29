<?php
// Page publique intégrable en iframe, sans session ni sélection de club.
header('Content-Type: text/html; charset=utf-8');
header('Access-Control-Allow-Origin: *');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Évolutions de Bridg'ette</title>
    <style>
        body { margin: 0; padding: 12px; font-family: Arial, sans-serif; color: #222; background: #fff; }
        h1 { font-size: 1.3rem; text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        .xlig { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #f2f2f2; }
        td:first-child { white-space: nowrap; }
    </style>
</head>
<body>
    <h1>Suivi des versions de l'application</h1>
    <?php require __DIR__ . '/version_news_table.inc.php'; ?>
</body>
</html>
