<?php

require_once __DIR__ . "/lib/database.php";

$pdo = obtenirConnexion();
$id = $_GET["id"];
$pdo->query(
    "UPDATE incident SET clos = TRUE WHERE id = " . $id
);

echo "Incident clôturé";
