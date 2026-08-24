<?php

require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"] ?? "";
$mot_de_passe = $data["mot_de_passe"] ?? "";

if (empty($email) || empty($mot_de_passe)) {
    echo json_encode([
        "success" => false,
        "message" => "Veuillez remplir tous les champs"
    ]);
    exit();
}

$sql = "SELECT * FROM utilisateurs WHERE email = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);

$user = $stmt->fetch();

if ($user && $mot_de_passe === $user["mot_de_passe"]) {

    echo json_encode([
        "success" => true,
        "message" => "Connexion réussie",
        "user" => [
            "id" => $user["id"],
            "email" => $user["email"]
        ]
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Email ou mot de passe incorrect"
    ]);
}