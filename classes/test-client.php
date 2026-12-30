
<?php
require_once __DIR__ . '/client.php';

$client01 = new Client();

$client01->nom = "moutia";
$client01->prenom = "laarfaoui";
$client01->email = "moutialaarfaoui@gmail.com";
$client01->telephone = "0612369587";

$client02 = new Client();

$client02->nom = "salah";
$client02->prenom = "laarfaoui";
$client02->email = "salahlaarfaoui@gmail.com";
$client02->telephone = "0612355587";

$clients = [$client01, $client02];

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
                            <?= e($client->nom) ?>
                        </td>

                        <td class="p-3">
                            <?= e($client->prenom) ?>
                        </td>

                        <td class="p-3">
                            <?= e($client->telephone) ?>
                        </td>

                        <td class="p-3">
                            <?= e($client->nomComplet()) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</section>

</body>
</html>
