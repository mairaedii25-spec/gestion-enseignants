<?php

require_once "config.php";

$method = $_SERVER["REQUEST_METHOD"];

/* =========================
   GET : récupérer les enseignants
   ========================= */

if ($method === "GET") {

    $stmt = $pdo->query("
        SELECT 
            id,
            matricule,
            nom,
            taux_horaire,
            nombre_heures,
            (taux_horaire * nombre_heures) AS prestation
        FROM enseignants
        ORDER BY id DESC
    ");

    $enseignants = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "enseignants" => $enseignants
    ]);

    exit();
}


/* =========================
   POST : ajouter
   ========================= */

if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    $matricule = trim($data["matricule"] ?? "");
    $nom = trim($data["nom"] ?? "");
    $taux_horaire = $data["taux_horaire"] ?? "";
    $nombre_heures = $data["nombre_heures"] ?? "";

    if (
        empty($matricule) ||
        empty($nom) ||
        $taux_horaire === "" ||
        $nombre_heures === ""
    ) {

        echo json_encode([
            "success" => false,
            "message" => "Veuillez remplir tous les champs"
        ]);

        exit();
    }

    try {

        $sql = "
            INSERT INTO enseignants
            (matricule, nom, taux_horaire, nombre_heures)
            VALUES (?, ?, ?, ?)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $matricule,
            $nom,
            $taux_horaire,
            $nombre_heures
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Enseignant ajouté avec succès"
        ]);

    } catch (PDOException $e) {

        if ($e->errorInfo[1] == 1062) {

            echo json_encode([
                "success" => false,
                "message" => "Ce matricule existe déjà"
            ]);

        } else {

            echo json_encode([
                "success" => false,
                "message" => "Erreur lors de l'ajout"
            ]);
        }
    }

    exit();
}


/* =========================
   PUT : modifier
   ========================= */

if ($method === "PUT") {

    $data = json_decode(file_get_contents("php://input"), true);

    $id = $data["id"] ?? null;
    $matricule = trim($data["matricule"] ?? "");
    $nom = trim($data["nom"] ?? "");
    $taux_horaire = $data["taux_horaire"] ?? "";
    $nombre_heures = $data["nombre_heures"] ?? "";

    if (
        !$id ||
        empty($matricule) ||
        empty($nom) ||
        $taux_horaire === "" ||
        $nombre_heures === ""
    ) {

        echo json_encode([
            "success" => false,
            "message" => "Données invalides"
        ]);

        exit();
    }

    try {

        $sql = "
            UPDATE enseignants
            SET
                matricule = ?,
                nom = ?,
                taux_horaire = ?,
                nombre_heures = ?
            WHERE id = ?
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $matricule,
            $nom,
            $taux_horaire,
            $nombre_heures,
            $id
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Enseignant modifié avec succès"
        ]);

    } catch (PDOException $e) {

        echo json_encode([
            "success" => false,
            "message" => "Erreur lors de la modification"
        ]);
    }

    exit();
}


/* =========================
   DELETE : supprimer
   ========================= */

if ($method === "DELETE") {

    $id = $_GET["id"] ?? null;

    if (!$id) {

        echo json_encode([
            "success" => false,
            "message" => "Identifiant manquant"
        ]);

        exit();
    }

    $stmt = $pdo->prepare(
        "DELETE FROM enseignants WHERE id = ?"
    );

    $stmt->execute([$id]);

    echo json_encode([
        "success" => true,
        "message" => "Enseignant supprimé avec succès"
    ]);

    exit();
}


echo json_encode([
    "success" => false,
    "message" => "Méthode non autorisée"
]);