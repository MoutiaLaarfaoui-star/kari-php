
<?php

require_once __DIR__ . '/client.php';

$clients = [];
$errors = [];

try {

    $client01 = new Client(
        "A",
        "Laarfaoui",
        "test@gmail.com",
        "0612369587"
    );

    $clients[] = $client01;

} catch (InvalidArgumentException $e) {

    $errors[] = "Client 01 : " . $e->getMessage();

}


try {

    $client02 = new Client(
        "Moutia",
        "Laarfaoui",
        "test@gmail.com",
        "1234"
    );

    $clients[] = $client02;

} catch (InvalidArgumentException $e) {

    $errors[] = "Client 02 : " . $e->getMessage();

}


try {

    $client03 = new Client(
        "Moutia",
        "Laarfaoui",
        "test@gmail.com",
        "0612369587"
    );

    $clients[] = $client03;

} catch (InvalidArgumentException $e) {

    $errors[] = "Client 03 : " . $e->getMessage();

}


function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des clients</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<section class="mt-6 rounded-2xl border bg-white p-5 shadow-sm">

    <h2 class="mb-4 text-lg font-extrabold">
        Les clients
    </h2>

    <?php foreach ($errors as $error): ?>

        <p class="mb-2 rounded-lg bg-red-100 p-3 text-red-600">
            <?= e($error) ?>
        </p>

    <?php endforeach; ?>

    <div class="max-h-[500px] overflow-auto rounded-xl border">

        <table class="w-full min-w-[900px] text-left text-sm">

            <thead class="sticky top-0 border-b bg-gray-100">

                <tr>
                    <th class="p-3">Nom</th>
                    <th class="p-3">Prenom</th>
                    <th class="p-3">Telephone</th>
                    <th class="p-3">Email</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($clients as $index => $client): ?>

                    <tr class="border-b transition hover:bg-gray-50">

                        <td class="p-3">
                            <?= e($client->getNom()) ?>
                        </td>

                        <td class="p-3">
                            <?= e($client->getPrenom()) ?>
                        </td>

                        <td class="p-3">
                            <?= e($client->getPhone()) ?>
                        </td>

                        <td class="p-3">
                            <?= e($client->getEmail()) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</section>

</body>
</html>
