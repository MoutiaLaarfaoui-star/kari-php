<?php
require_once __DIR__ . '/db.php';

$marque = "";
$prix_jour = "";
$modele = "";
$immatriculation = "";

$errormesage = "";
$succsesmesage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $marque = trim($_POST["marque"] ?? "");
    $modele = trim($_POST["modele"] ?? "");
    $immatriculation = trim($_POST["immatriculation"] ?? "");
    $prix_jour = trim($_POST["prix_jour"] ?? "");

    if (
        empty($marque) ||
        empty($modele) ||
        empty($immatriculation) ||
        empty($prix_jour)
    ) {
        $errormessage = "Please fill in all fields!";
    } 
    else {
        try {
            $sql = "INSERT INTO vehicule (marque, modele, immatriculation, prix_jour)
                    VALUES (:marque, :modele, :immatriculation, :prix_jour)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':marque' => $marque,
                ':modele' => $modele,
                ':immatriculation' => $immatriculation,
                ':prix_jour' => $prix_jour
            ]);

            $marque = "";
            $prix_jour = "";
            $modele = "";
            $immatriculation = "";

            $succsesmesage = "vehicule added successfully!";

        } catch (PDOException $e) {
            $errormesage = "Database error: " . $e->getMessage();
        }
    }
}


$id_client = "";
$id_vehicule = "";
$date_debut = "";
$date_fin = "";
$prix_jour = "";
$caution = "0";
$statut = "en_attente";

$errormessag = "";
$succsesmessag = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get data from form
    $id_client = trim($_POST["id_client"] ?? "");
    $id_vehicule = trim($_POST["id_vehicule"] ?? "");
    $date_debut = trim($_POST["date_debut"] ?? "");
    $date_fin = trim($_POST["date_fin"] ?? "");
    $prix_jour = trim($_POST["prix_jour"] ?? "");
    $caution = trim($_POST["caution"] ?? "0");
    $statut = trim($_POST["statut"] ?? "");

    // Check empty fields
    if (
        empty($id_client) ||
        empty($id_vehicule) ||
        empty($date_debut) ||
        empty($date_fin) ||
        $prix_jour === "" ||
        $caution === "" ||
        empty($statut)
    ) {

        $errormessage = "Please fill in all fields!";

    } elseif ($date_fin <= $date_debut) {

        $errormessage = "End date must be after start date!";

    } elseif (!is_numeric($prix_jour) || $prix_jour <= 0 || !is_numeric($caution) || $caution < 0) {

        $errormessage = "Invalid price or deposit!";

    } else {

        try {

            $sql = "INSERT INTO reservation
            (id_client, id_vehicule, date_debut, date_fin, prix_jour, caution, statut)
            VALUES
            (:id_client, :id_vehicule, :date_debut, :date_fin, :prix_jour, :caution, :statut)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':id_client' => $id_client,
                ':id_vehicule' => $id_vehicule,
                ':date_debut' => $date_debut,
                ':date_fin' => $date_fin,
                ':prix_jour' => $prix_jour,
                ':caution' => $caution,
                ':statut' => $statut
            ]);

            // Reset form
            $id_client = "";
            $id_vehicule = "";
            $date_debut = "";
            $date_fin = "";
            $prix_jour = "";
            $caution = "0";
            $statut = "en_attente";

            $succsesmessag = "Location added successfully!";

        } catch (PDOException $e) {

            $errormessag = "Database error: " . $e->getMessage();

        }
    }
}



$date_entretien = "";
$description = "";
$id_vehicule = "";

$succsesmesage = "";
$errormesage = "";

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['id_vehicule'], $_POST['date_entretien'], $_POST['description'])
) {

    $date_entretien = trim($_POST["date_entretien"]);
    $description = trim($_POST["description"]);
    $id_vehicule = trim($_POST["id_vehicule"]);

    if (
        empty($date_entretien) ||
        empty($description) ||
        empty($id_vehicule)
    ) {

        $errormesage = "Please fill in all fields!";

    } else {

        try {

            $sql = "INSERT INTO entretien
                    (id_vehicule, date_entretien, description)
                    VALUES
                    (:id_vehicule, :date_entretien, :description)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':id_vehicule' => $id_vehicule,
                ':date_entretien' => $date_entretien,
                ':description' => $description
            ]);

            $date_entretien = "";
            $description = "";
            $id_vehicule = "";

            $succsesmesage = "Maintenance added successfully!";

        } catch (PDOException $e) {

            $errormesage = "Database error: " . $e->getMessage();

        }
    }
}


$montant = "";
$date_paiement = "";
$id_reservation = "";

$succ = "";
$err = "";

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['montant'], $_POST['date_paiement'], $_POST['id_reservation'])
) {

    $montant = trim($_POST["montant"]);
    $date_paiement = trim($_POST["date_paiement"]);
    $id_reservation = trim($_POST["id_reservation"]);

    if (
        empty($montant) ||
        empty($date_paiement) ||
        empty($id_reservation)
    ) {

        $errormesage = "Please fill in all fields!";

    } else {

        try {

            $sql = "INSERT INTO paiement
                    (id_reservation, montant, date_paiement)
                    VALUES
                    (:id_reservation, :montant, :date_paiement)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':id_reservation' => $id_reservation,
                ':montant' => $montant,
                ':date_paiement' => $date_paiement
            ]);

           $montant = "";
           $date_paiement = "";
           $id_reservation = "";

            $succ = "paiement added successfully!";

        } catch (PDOException $e) {

            $err = "Database error: " . $e->getMessage();

        }
    }
}
