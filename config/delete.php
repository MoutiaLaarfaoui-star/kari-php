<?php

// Delete only the record type explicitly submitted by a confirmation form.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $deleteTargets = [
        'client' => ['id_client', 'client'],
        'vehicle' => ['id_vehicule', 'vehicule'],
        'reserv' => ['id_reservation', 'reservation'],
        'entretien' => ['id_entretien', 'entretien'],
        'paiement' => ['id_paiement', 'paiement'],
    ];

    $formType = $_POST['form_type'] ?? '';
    if (isset($deleteTargets[$formType])) {
        [$idField, $table] = $deleteTargets[$formType];
        $id = filter_var($_POST[$idField] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id !== false) {
            $statement = $pdo->prepare("DELETE FROM {$table} WHERE {$idField} = :id");
            $statement->execute(['id' => $id]);
        }
    }

    header('Location: index.php');
    exit;
}
