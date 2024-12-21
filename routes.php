<?php
// Définir la page par défaut
$page = 'about';

// Vérifie si un paramètre 'page' est passé dans l'URL
if (isset($_GET['page'])) {
    $requestedPage = basename($_GET['page']); // Récupère la page demandée sans chemin dangereux
    $file = $requestedPage . '.php';

    // Vérifie si le fichier existe avant de l'inclure
    if (file_exists($file)) {
        $page = $requestedPage;
    } else {
        $page = '404'; // Page non trouvée
    }
}

// Inclure la page correspondante
include $page . '.php';
