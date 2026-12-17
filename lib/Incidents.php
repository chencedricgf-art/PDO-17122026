<?php
    function creerIncident(
        PDO $pdo,
        string $titre,
        int $priorite
    ): int {
        $sql = "
            INSERT INTO incident (titre, priorite)
            VALUES (:titre, :priorite)
            RETURNING id
        ";          
        $requete = $pdo->prepare($sql);
        $requete->execute([
            "titre" => $titre,
            "priorite" => $priorite
        ]);
        return (int) $requete->fetchColumn();
    }
        

    function obtenirTousLesIncidents(PDO $pdo): array
{
    $sql = "
        SELECT id, titre, priorite, clos, cree_le
        FROM incident
        ORDER BY priorite ASC, id ASC
    ";
    $requete = $pdo->query($sql);

        return $requete->fetchAll();
}
