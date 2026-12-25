<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['record_type'])) {
    $id = $_POST['record_id'];

    if ($_POST['record_type'] === 'client') {
        $sql = 'UPDATE client SET nom = ?, prenom = ?, telephone = ?, email = ? WHERE id_client = ?';
        $statement = $pdo->prepare($sql);
        $statement->execute([$_POST['nom'], $_POST['prenom'], $_POST['telephone'], $_POST['email'], $id]);
    }

    if ($_POST['record_type'] === 'vehicle') {
        $sql = 'UPDATE vehicule SET marque = ?, modele = ?, immatriculation = ?, prix_jour = ? WHERE id_vehicule = ?';
        $statement = $pdo->prepare($sql);
        $statement->execute([$_POST['marque'], $_POST['modele'], $_POST['immatriculation'], $_POST['prix_jour'], $id]);
    }

    if ($_POST['record_type'] === 'reservation') {
        $sql = 'UPDATE reservation SET id_client = ?, id_vehicule = ?, date_debut = ?, date_fin = ?, prix_jour = ?, caution = ?, statut = ? WHERE id_reservation = ?';
        $statement = $pdo->prepare($sql);
        $statement->execute([$_POST['id_client'], $_POST['id_vehicule'], $_POST['date_debut'], $_POST['date_fin'], $_POST['prix_jour'], $_POST['caution'], $_POST['statut'], $id]);
    }

    if ($_POST['record_type'] === 'entretien') {
        $sql = 'UPDATE entretien SET id_vehicule = ?, date_entretien = ?, description = ? WHERE id_entretien = ?';
        $statement = $pdo->prepare($sql);
        $statement->execute([$_POST['id_vehicule'], $_POST['date_entretien'], $_POST['description'], $id]);
    }

      if ($_POST['record_type'] === 'paiement') {
        $sql = 'UPDATE paiement SET id_reservation = ?, date_paiement = ?, montant = ? WHERE id_paiement = ?';
        $statement = $pdo->prepare($sql);
        $statement->execute([$_POST['id_reservation'], $_POST['date_paiement'], $_POST['montant'], $id]);
    }

    header('Location: index.php');
    exit;
}
