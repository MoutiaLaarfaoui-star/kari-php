<?php
require_once __DIR__ . '/db.php';
// Default values
$errormesage = "";
$succsesmesage = "";

$errormessag = "";
$succsesmessag = "";

$errormessage = "";
$succsesmessage = "";

$err = "";
$succ = "";


// 1. ADD VEHICLE

// Vehicle form
$marque = "";
$modele = "";
$immatriculation = "";
$prix_jour = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['vehicule'] ?? '') === 'vehicle') {

    try {
        $marque = trim($_POST['marque'] ?? '');
        $modele = trim($_POST['modele'] ?? '');
        $immatriculation = trim($_POST['immatriculation'] ?? '');
        $prix_jour = trim($_POST['prix_jour'] ?? '');

        if ($marque === '' || $modele === '' || $immatriculation === '' || $prix_jour === '') {
            throw new Exception("Please fill in all vehicle fields!");
        }

        if (!is_numeric($prix_jour) || $prix_jour <= 0) {
            throw new Exception("Invalid daily price!");
        }

        $stmt = $pdo->prepare("INSERT INTO vehicule (marque, modele, immatriculation, prix_jour) VALUES (?, ?, ?, ?)");
        $stmt->execute([$marque, $modele, $immatriculation, $prix_jour]);

        $succsesmesage = "Vehicle added successfully!";

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errormesage = "A database error occurred.";
    } catch (Exception $e) {
        $errormesage = $e->getMessage();
    }
}


// 2. ADD CLIENT

// Client form
$nom = "";
$prenom = "";
$email = "";
$telephone = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['client'] ?? '') === 'client') {

    try {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');

        if ($nom === '' || $prenom === '' || $email === '' || $telephone === '') {
            throw new Exception("Please fill in all client fields!");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email address!");
        }

        if (!preg_match('/^(05|06|07)[0-9]{8}$/', $telephone)) {
            throw new Exception("Invalid Moroccan phone number!");
        }

        $stmt = $pdo->prepare("INSERT INTO client (nom, prenom, telephone, email) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $telephone, $email]);

        $succsesmessage = "Client added successfully!";

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errormessage = "A database error occurred.";
    } catch (Exception $e) {
        $errormessage = $e->getMessage();
    }
}


// 3. ADD RESERVATION
// Reservation form
$id_client = "";
$id_vehicule = "";
$date_debut = "";
$date_fin = "";
$caution = "0";
$statut = "en_attente";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['reservation'] ?? '') === 'reservation') {

    try {
        $id_client = trim($_POST['id_client'] ?? '');
        $id_vehicule = trim($_POST['id_vehicule'] ?? '');
        $date_debut = trim($_POST['date_debut'] ?? '');
        $date_fin = trim($_POST['date_fin'] ?? '');
        $prix_jour = trim($_POST['prix_jour'] ?? '');
        $caution = trim($_POST['caution'] ?? '0');
        $statut = trim($_POST['statut'] ?? '');

        if ($id_client === '' || $id_vehicule === '' || $date_debut === '' || $date_fin === '' || $prix_jour === '' || $caution === '' || $statut === '') {
            throw new Exception("Please fill in all reservation fields!");
        }

        if ($date_fin <= $date_debut) {
            throw new Exception("End date must be after start date!");
        }

        if (!is_numeric($prix_jour) || $prix_jour <= 0 || !is_numeric($caution) || $caution < 0) {
            throw new Exception("Invalid price or deposit!");
        }

        if (!in_array($statut, ['confirmee', 'en_attente', 'annulee'], true)) {
            throw new Exception("Invalid reservation status!");
        }

        // Check client
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM client WHERE id_client = ?");
        $stmt->execute([$id_client]);

        if (!$stmt->fetchColumn()) {
            throw new Exception("Client not found!");
        }

        // Check vehicle
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM vehicule WHERE id_vehicule = ?");
        $stmt->execute([$id_vehicule]);

        if (!$stmt->fetchColumn()) {
            throw new Exception("Vehicle not found!");
        }

        // Check overlapping reservations
        if ($statut === 'confirmee') {
            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM reservation
                WHERE id_vehicule = ?
                AND LOWER(statut) IN ('confirmee', 'en_cours')
                AND date_debut <= ?
                AND date_fin >= ?
            ");

            $stmt->execute([$id_vehicule, $date_fin, $date_debut]);

            if ($stmt->fetchColumn() > 0) {
                throw new Exception("This vehicle is already reserved for these dates!");
            }
        }

        $stmt = $pdo->prepare("
            INSERT INTO reservation
            (id_client, id_vehicule, date_debut, date_fin, prix_jour, caution, statut)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([$id_client, $id_vehicule, $date_debut, $date_fin, $prix_jour, $caution, $statut]);

        $succsesmessag = "Reservation added successfully!";

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errormessag = "A database error occurred.";
    } catch (Exception $e) {
        $errormessag = $e->getMessage();
    }
}


// 4. ADD MAINTENANCE

// Maintenance form
$date_entretien = "";
$description = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['entretient'] ?? '') === 'maintenance') {

    try {
        $date_entretien = trim($_POST['date_entretien'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $id_vehicule = trim($_POST['id_vehicule'] ?? '');

        if ($date_entretien === '' || $description === '' || $id_vehicule === '') {
            throw new Exception("Please fill in all maintenance fields!");
        }

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM vehicule WHERE id_vehicule = ?");
        $stmt->execute([$id_vehicule]);

        if (!$stmt->fetchColumn()) {
            throw new Exception("Vehicle not found!");
        }

        $stmt = $pdo->prepare("INSERT INTO entretien (id_vehicule, date_entretien, description) VALUES (?, ?, ?)");
        $stmt->execute([$id_vehicule, $date_entretien, $description]);

        $succsesmesage = "Maintenance added successfully!";

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errormesage = "A database error occurred.";
    } catch (Exception $e) {
        $errormesage = $e->getMessage();
    }
}


// 5. ADD PAYMENT

// Payment form
$montant = "";
$date_paiement = "";
$id_reservation = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['paiement'] ?? '') === 'payment') {

    try {
        $montant = trim($_POST['montant'] ?? '');
        $date_paiement = trim($_POST['date_paiement'] ?? '');
        $id_reservation = trim($_POST['id_reservation'] ?? '');

        if ($montant === '' || $date_paiement === '' || $id_reservation === '') {
            throw new Exception("Please fill in all payment fields!");
        }

        if (!is_numeric($montant) || $montant <= 0) {
            throw new Exception("Invalid payment amount!");
        }

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservation WHERE id_reservation = ?");
        $stmt->execute([$id_reservation]);

        if (!$stmt->fetchColumn()) {
            throw new Exception("Reservation not found!");
        }

        $stmt = $pdo->prepare("INSERT INTO paiement (id_reservation, montant, date_paiement) VALUES (?, ?, ?)");
        $stmt->execute([$id_reservation, $montant, $date_paiement]);

        $succ = "Payment added successfully!";

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $err = "A database error occurred.";
    } catch (Exception $e) {
        $err = $e->getMessage();
    }
}

?>