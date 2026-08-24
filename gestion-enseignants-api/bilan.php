<?php

require_once "config.php";

$sql = "
    SELECT
        COUNT(*) AS nombre_enseignants,
        COALESCE(SUM(taux_horaire * nombre_heures), 0) AS total,
        COALESCE(MIN(taux_horaire * nombre_heures), 0) AS minimum,
        COALESCE(MAX(taux_horaire * nombre_heures), 0) AS maximum
    FROM enseignants
";

$stmt = $pdo->query($sql);

$bilan = $stmt->fetch();

$sql2 = "
    SELECT
        nom,
        (taux_horaire * nombre_heures) AS prestation
    FROM enseignants
    ORDER BY prestation DESC
";

$stmt2 = $pdo->query($sql2);

$graphique = $stmt2->fetchAll();

echo json_encode([
    "success" => true,
    "bilan" => $bilan,
    "graphique" => $graphique
]);