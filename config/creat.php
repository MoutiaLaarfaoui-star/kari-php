<?php
require_once __DIR__ . '/db.php';
$nom = "";
$prenom = "";
$email = "";
$telephone = "";

$errormessage = "";
$succsesmessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");

    if (
        empty($nom) ||
        empty($prenom) ||
        empty($email) ||
        empty($telephone) ||
        !preg_match("/^(06|07|05)[0-9]{8}$/", $telephone)
    ) {
        $errormessage = "Please fill in all fields!";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errormessage = "Invalid email address!";
    }
    else {
        try {
            $sql = "INSERT INTO client (nom, prenom, telephone, email)
                    VALUES (:nom, :prenom, :telephone, :email)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':telephone' => $telephone,
                ':email' => $email
            ]);

            $nom = "";
            $prenom = "";
            $email = "";
            $telephone = "";

            $succsesmessage = "Client added successfully!";

        } catch (PDOException $e) {
            $errormessage = "Database error: " . $e->getMessage();
        }
    }
}


