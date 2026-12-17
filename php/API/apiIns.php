<?php
header("Content-Type: application/json");

// Vérification méthode HTTP
$request_method = $_SERVER["REQUEST_METHOD"];
if ($request_method !== 'POST') {
    header("HTTP/1.0 405 Method Not Allowed");
    echo json_encode(["message" => "Méthode non autorisée. Seules les requêtes POST sont autorisées."]);
    exit;
}

include("db_connect.php");

// Traitement des données
try {
    // Récupération des données
    if (!empty($_POST)) {
        $data = $_POST;
    } else {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
    }

    // Validation
    if (empty($data)) {
        throw new InvalidArgumentException("Aucune donnée reçue");
    }

    if (empty($data['idUtilisateur']) || empty($data['idActivite'])) {
        throw new InvalidArgumentException("Champs requis manquants : idUtilisateur et idActivite");
    }

    // Vérification existence
    $check = $conn->prepare("SELECT id FROM inscription WHERE idUtilisateur = ? AND idActivite = ?");
    $check->execute([$data['idUtilisateur'], $data['idActivite']]);
    
    if ($check->fetch()) {
        throw new InvalidArgumentException("Vous êtes déjà inscrit à cette activité");
    }

    // Insertion
    $stmt = $conn->prepare("INSERT INTO inscription (idUtilisateur, idActivite, date_inscription) VALUES (?, ?, NOW())");
    
    if ($stmt->execute([$data['idUtilisateur'], $data['idActivite']])) {
        echo json_encode([
            'success' => true,
            'message' => 'Inscription à l\'activité réussie !',
            'registration_id' => $conn->lastInsertId()
        ]);
    } else {
        throw new Exception("Erreur lors de l'inscription");
    }
} catch (InvalidArgumentException $e) {
    // Erreur de saisie : le message est destiné à l'utilisateur
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} catch (Exception $e) {
    // Erreur technique : détail dans les logs, message générique au client
    error_log('GSB apiIns.php : ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "Erreur lors de l'inscription"
    ]);
}
