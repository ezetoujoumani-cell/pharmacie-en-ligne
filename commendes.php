<?php
header('Content-Type: application/json; charset=utf-8');
require 'config.php';

// 1. Récupérer le catalogue (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query("SELECT * FROM medicaments ORDER BY nom ASC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// 2. Enregistrer une commande (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_client = trim($_POST['nom_client'] ?? '');
    $telephone  = trim($_POST['telephone'] ?? '');
    $adresse    = trim($_POST['adresse'] ?? '');
    $med_id     = (int)($_POST['medicament_id'] ?? 0);
    $quantite   = (int)($_POST['quantite'] ?? 0);

    if (!$nom_client || !$telephone || !$adresse || $med_id <= 0 || $quantite <= 0) {
        echo json_encode(['ok' => false, 'message' => 'Veuillez remplir tous les champs.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM medicaments WHERE id = ?");
    $stmt->execute([$med_id]);
    $med = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$med || $med['stock'] < $quantite) {
        echo json_encode(['ok' => false, 'message' => 'Stock insuffisant pour ce médicament.']);
        exit;
    }

    $total = $med['prix'] * $quantite;

    try {
        $pdo->beginTransaction();

        $stmtCmd = $pdo->prepare("INSERT INTO commandes (nom_client, telephone, adresse, total) VALUES (?, ?, ?, ?)");
        $stmtCmd->execute([$nom_client, $telephone, $adresse, $total]);
        $commande_id = $pdo->lastInsertId();

        $stmtDet = $pdo->prepare("INSERT INTO details_commande (commande_id, medicament_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
        $stmtDet->execute([$commande_id, $med_id, $quantite, $med['prix']]);

        $stmtStock = $pdo->prepare("UPDATE medicaments SET stock = stock - ? WHERE id = ?");
        $stmtStock->execute([$quantite, $med_id]);

        $pdo->commit();
        echo json_encode(['ok' => true, 'message' => "Commande #$commande_id enregistrée ! Total : {$total} MRU."]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['ok' => false, 'message' => 'Erreur serveur lors de la commande.']);
    }
    exit;
}