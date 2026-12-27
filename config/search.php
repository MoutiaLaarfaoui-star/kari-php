<?php

require_once __DIR__ . '/db.php';

$search = trim($_GET['search'] ?? '');

$stmt = $pdo->prepare("
    SELECT * FROM client
    WHERE nom LIKE :search
");

$stmt->execute([
    ':search' => "%$search%"
]);

$clientsfind = $stmt->fetchAll(PDO::FETCH_ASSOC);