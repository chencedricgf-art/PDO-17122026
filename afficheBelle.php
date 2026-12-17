<?php
declare(strict_types=1);
require_once __DIR__ . "/lib/database.php";
require_once __DIR__ . "/lib/incidents.php";
try {
    $pdo = obtenirConnexion();
    $incidents = obtenirTousLesIncidents($pdo);
} catch (PDOException $exception) {
    http_response_code(500);
    echo "Service temporairement indisponible";
    return;
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Incidents</title>
<h1>Incidents</h1>
<?php if (count($incidents) === 0): ?>
    <p>Aucun incident.</p>
<?php else: ?>
    <table>
        <tr><th>Titre</th><th>Priorité</th><th>État</th></tr>
        <?php foreach ($incidents as $incident): ?>
            <tr>
                <td><?= htmlspecialchars($incident["titre"]) ?></td>
                <td><?= $incident["priorite"] ?></td>
                <td><?= $incident["clos"] ? "Clos" : "Ouvert" ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>