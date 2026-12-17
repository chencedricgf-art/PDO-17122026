<?php
require "lib/database.php" ;
require "lib/incidents.php" ;

try {
    $pdo = obtenirConnexion() ;
    echo "OK" ;
    $titre = trim($_POST["titre"] ?? "");
    $priorite = filter_var(
        $_POST["priorite"] ?? null,
        FILTER_VALIDATE_INT
    );

    $erreurs = [];
    if ($titre === "") {
        $erreurs["titre"] = "Titre obligatoire";
    }

    if ($priorite === false || $priorite < 1 || $priorite > 4) {
        $erreurs["priorite"] = "Priorité invalide";
    }

    if (count($erreurs) === 0) {
        $id = creerIncident($pdo, $titre, $priorite);
    }
}
catch  (PDOException $exception) {
    echo "Connexion impossible";
}


