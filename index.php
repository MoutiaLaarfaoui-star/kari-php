
<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/creat.php';
require_once __DIR__ . '/config/delete.php';
require_once __DIR__ . '/config/edit.php';

// =====================================
// DASHBOARD STATISTICS
// =====================================

// Total vehicles
$total_vehicules = (int) $pdo
    ->query("SELECT COUNT(*) FROM vehicule")
    ->fetchColumn();

// vehicles despo 
$sql_disponibles = "
    SELECT COUNT(*)
    FROM vehicule v
    WHERE NOT EXISTS (
        SELECT 1
        FROM reservation r
        WHERE r.id_vehicule = v.id_vehicule
        AND LOWER(r.statut) IN ('confirmee', 'en_cours')
        AND CURDATE() BETWEEN r.date_debut AND r.date_fin
    )
";

$total_disponibles = (int) $pdo
    ->query($sql_disponibles)
    ->fetchColumn();

// Active rentals
$total_actives = $total_vehicules - $total_disponibles;

// Total reservations
$total_reservations = (int) $pdo
    ->query("SELECT COUNT(*) FROM reservation")
    ->fetchColumn();

// Total clients
$total_clients = (int) $pdo
    ->query("SELECT COUNT(*) FROM client")
    ->fetchColumn();

// Total payments
$total_paiements = (float) $pdo
    ->query("SELECT COALESCE(SUM(montant), 0) FROM paiement")
    ->fetchColumn();

// =====================================
// DATA FOR SELECT INPUTS
// =====================================

$clients = $pdo->query("
    SELECT *
    FROM client
    ORDER BY nom ASC
")->fetchAll(PDO::FETCH_ASSOC);

$vehicules = $pdo->query("
    SELECT id_vehicule, marque, modele, immatriculation
    FROM vehicule
    ORDER BY id_vehicule DESC
")->fetchAll(PDO::FETCH_ASSOC);

$reservations = $pdo->query("
    SELECT id_reservation, statut
    FROM reservation
    ORDER BY id_reservation DESC
")->fetchAll(PDO::FETCH_ASSOC);

// =====================================
// DATA FOR DASHBOARD TABLES
// =====================================

$liste_vehicules = $pdo->query("
    SELECT *
    FROM vehicule
    ORDER BY id_vehicule DESC
")->fetchAll(PDO::FETCH_ASSOC);

$liste_reservations = $pdo->query("
    SELECT
        r.*,
        c.nom,
        c.prenom,
        v.marque,
        v.modele,
        v.immatriculation
    FROM reservation r
    INNER JOIN client c ON r.id_client = c.id_client
    INNER JOIN vehicule v ON r.id_vehicule = v.id_vehicule
    ORDER BY r.id_reservation DESC
")->fetchAll(PDO::FETCH_ASSOC);

$liste_entretiens = $pdo->query("
    SELECT
        e.*,
        v.marque,
        v.modele,
        v.immatriculation
    FROM entretien e
    INNER JOIN vehicule v ON e.id_vehicule = v.id_vehicule
    ORDER BY e.date_entretien DESC
")->fetchAll(PDO::FETCH_ASSOC);

$liste_paiement = $pdo->query("SELECT * FROM paiement ORDER BY id_paiement DESC")
    ->fetchAll(PDO::FETCH_ASSOC);

// Helper to escape output
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!doctype html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Tableau de bord de gestion de flotte KARI.">

    <title>Tableau de bord — KARI</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["DM Sans", "sans-serif"],
                        display: ["Manrope", "sans-serif"],
                    },
                    colors: {
                        ink: "#15251f",
                        forest: "#1d5945",
                        mint: "#dff3e8",
                        lime: "#c5f277",
                    },
                },
            },
        };
    </script>
</head>

<body class="min-h-screen overflow-x-hidden bg-[#f5f7f4] font-sans text-ink antialiased">

<div class="min-h-screen lg:grid lg:grid-cols-[250px_minmax(0,1fr)]">

    <!-- ================================= -->
    <!-- SIDEBAR -->
    <!-- ================================= -->

    <aside class="bg-ink px-5 py-6 text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col">

        <div class="flex items-center justify-between">

            <a href="index.php" class="flex items-center gap-3">

                <span class="grid h-10 w-10 place-items-center rounded-xl bg-lime font-display text-lg font-extrabold text-forest">
                    K.
                </span>

                <span>
                    <span class="block font-display text-lg font-extrabold">KARI</span>
                    <span class="block text-xs text-white/50">Gestion de flotte</span>
                </span>

            </a>

            <button
                id="menu-toggle"
                type="button"
                class="grid h-10 w-10 place-items-center rounded-xl border border-white/15 transition duration-200 hover:border-lime/60 hover:bg-white/10 hover:text-lime focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-lime lg:hidden"
            >
                ☰
            </button>

        </div>

        <p class="mb-3 mt-8 text-[10px] font-bold uppercase tracking-[0.18em] text-white/40">
            Menu
        </p>

        <nav id="dashboard-nav" class="hidden grid-cols-2 gap-2 lg:flex lg:flex-col">

            <a href="#overview" class="dashboard-link group flex items-center gap-3 rounded-xl border border-white/10 bg-white/10 px-3 py-3 text-sm font-bold text-white shadow-sm transition duration-200 hover:translate-x-1 hover:border-lime/30 hover:bg-white/15 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-lime">
                ▦ Vue d’ensemble
            </a>

            <a href="#fleet" class="dashboard-link group flex items-center gap-3 rounded-xl border border-transparent px-3 py-3 text-sm text-white/65 transition duration-200 hover:translate-x-1 hover:border-white/10 hover:bg-white/10 hover:text-lime hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-lime">
                ◉ Parc automobile
            </a>

            <a href="#reservations" class="dashboard-link group flex items-center gap-3 rounded-xl border border-transparent px-3 py-3 text-sm text-white/65 transition duration-200 hover:translate-x-1 hover:border-white/10 hover:bg-white/10 hover:text-lime hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-lime">
                ▤ Réservations
            </a>

            <a href="#maintenance" class="dashboard-link group flex items-center gap-3 rounded-xl border border-transparent px-3 py-3 text-sm text-white/65 transition duration-200 hover:translate-x-1 hover:border-white/10 hover:bg-white/10 hover:text-lime hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-lime">
                ⚙ Entretiens
            </a>

            <a href="#admin-actions" class="dashboard-link group flex items-center gap-3 rounded-xl border border-transparent px-3 py-3 text-sm text-white/65 transition duration-200 hover:translate-x-1 hover:border-white/10 hover:bg-white/10 hover:text-lime hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-lime">
                ＋ Administration
            </a>

        </nav>

        <div class="mt-auto hidden rounded-2xl border border-white/10 bg-white/[0.04] p-4 lg:block">
            <p class="text-xs font-bold text-lime">Mode connecté</p>
            <p class="mt-2 text-xs leading-5 text-white/55">
                Les données sont enregistrées dans votre base de données MySQL.
            </p>
        </div>

    </aside>


    <!-- ================================= -->
    <!-- MAIN CONTENT -->
    <!-- ================================= -->

    <main id="overview" class="min-w-0 px-5 py-7 sm:px-8 lg:px-10 lg:py-9">

        <!-- HEADER -->

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">

            <div>
                <p class="text-sm font-semibold text-ink/50">
                    Bonjour, bienvenue dans votre espace
                </p>

                <h1 class="mt-1 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Tableau de bord
                </h1>
            </div>

            <p id="today-label" class="text-sm font-semibold text-ink/60"></p>

        </header>


        <!-- ================================= -->
        <!-- STATISTICS -->
        <!-- ================================= -->

        <section class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-5">

            <!-- Vehicles -->

            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

                <p class="text-sm font-semibold text-ink/55">
                    Véhicules au total
                </p>

                <p class="mt-4 font-display text-3xl font-extrabold">
                    <?= e($total_vehicules) ?>
                </p>

                <p class="mt-1 text-xs text-ink/45">
                    Dans le parc automobile
                </p>

            </article>


            <!-- Available -->

            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

                <p class="text-sm font-semibold text-ink/55">
                    Disponibles aujourd’hui
                </p>

                <p class="mt-4 font-display text-3xl font-extrabold">
                    <?= e($total_disponibles) ?>
                </p>

                <p class="mt-1 text-xs text-ink/45">
                    Véhicules disponibles
                </p>

            </article>


            <!-- Active -->

            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

                <p class="text-sm font-semibold text-ink/55">
                    Locations actives
                </p>

                <p class="mt-4 font-display text-3xl font-extrabold">
                    <?= e($total_actives) ?>
                </p>

                <p class="mt-1 text-xs text-ink/45">
                    Véhicules non disponibles
                </p>

            </article>


            <!-- Reservations -->

            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

                <p class="text-sm font-semibold text-ink/55">
                    Réservations
                </p>

                <p class="mt-4 font-display text-3xl font-extrabold">
                    <?= e($total_reservations) ?>
                </p>

                <p class="mt-1 text-xs text-ink/45">
                    Total des réservations
                </p>

            </article>


            <!-- Payments -->

            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

                <p class="text-sm font-semibold text-ink/55">
                    Paiements enregistrés
                </p>

                <p class="mt-4 font-display text-2xl font-extrabold">
                    <?= $formatted = number_format($total_paiements / 100, 2, ',', ''); ?> DH
                </p>

                <p class="mt-1 text-xs text-ink/45">
                    Total encaissé
                </p>

            </article>

        </section>


        <!-- ================================= -->
        <!-- ADMINISTRATION -->
        <!-- ================================= -->

        <section id="admin-actions" class="mt-6 rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-5">

                <h2 class="font-display text-lg font-extrabold">
                    Administration
                </h2>

                <p class="mt-1 text-sm leading-6 text-ink/55">
                    Ajoute des clients, véhicules, réservations, entretiens ou paiements.
                </p>

            </div>


            <div id="add" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">


                <!-- ================================= -->
                <!-- ADD CLIENT -->
                <!-- ================================= -->

                <details  class="rounded-xl border border-black/[0.08] p-4">

                    <summary id="clientDetails" class="cursor-pointer font-bold text-forest">
                        Ajouter un client
                    </summary>

                    <form method="POST" action="" class="mt-4 space-y-3">

                        <input type="hidden" name="client" value="client">

                        <div id="add-client" class="grid grid-cols-2 gap-3">

                            <label class="block text-xs font-semibold text-ink/60">
                                Prénom

                                <input
                                    name="prenom"
                                    required
                                    value="<?= e($prenom) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                            <label class="block text-xs font-semibold text-ink/60">
                                Nom

                                <input
                                    name="nom"
                                    required
                                    value="<?= e($nom) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                        </div>


                        <label class="block text-xs font-semibold text-ink/60">
                            Téléphone

                            <input
                                name="telephone"
                                type="tel"
                                required
                                value="<?= e($telephone) ?>"
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                            >
                        </label>


                        <label class="block text-xs font-semibold text-ink/60">
                            E-mail

                            <input
                                name="email"
                                type="email"
                                required
                                value="<?= e($email) ?>"
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                            >
                        </label>


                        <?php if (!empty($errormessage)): ?>
                            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700">
                                <?= e($errormessage) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($succsesmessage)): ?>
                            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-700">
                                <?= e($succsesmessage) ?>
                            </div>
                        <?php endif; ?>


                        <button
                            type="submit"
                            class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
                        >
                            Enregistrer le client
                        </button>

                    </form>

                </details>


                <!-- ================================= -->
                <!-- ADD VEHICLE -->
                <!-- ================================= -->

                <details class="rounded-xl border border-black/[0.08] p-4">

                    <summary class="cursor-pointer font-bold text-forest">
                        Ajouter une voiture
                    </summary>

                    <form method="POST" action="" class="mt-4 space-y-3">

                        <input type="hidden" name="vehicule" value="vehicle">


                        <label class="block text-xs font-semibold text-ink/60">
                            Immatriculation

                            <input
                                name="immatriculation"
                                required
                                value="<?= e($immatriculation) ?>"
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm uppercase"
                            >
                        </label>


                        <div class="grid grid-cols-2 gap-3">

                            <label class="block text-xs font-semibold text-ink/60">
                                Marque

                                <input
                                    name="marque"
                                    required
                                    value="<?= e($marque) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                            <label class="block text-xs font-semibold text-ink/60">
                                Modèle

                                <input
                                    name="modele"
                                    required
                                    value="<?= e($modele) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                        </div>


                        <label class="block text-xs font-semibold text-ink/60">
                            Prix / jour (DH)

                            <input
                                name="prix_jour"
                                type="number"
                                min="0.01"
                                step="0.01"
                                required
                                value="<?= e($prix_jour) ?>"
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                            >
                        </label>


                        <?php if (!empty($errormesage)): ?>
                            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700">
                                <?= e($errormesage) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($succsesmesage)): ?>
                            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-700">
                                <?= e($succsesmesage) ?>
                            </div>
                        <?php endif; ?>


                        <button
                            type="submit"
                            class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
                        >
                            Enregistrer la voiture
                        </button>

                    </form>

                </details>


                <!-- ================================= -->
                <!-- ADD RESERVATION -->
                <!-- ================================= -->

                <details class="rounded-xl border border-black/[0.08] p-4">

                    <summary class="cursor-pointer font-bold text-forest">
                        Ajouter une réservation
                    </summary>

                    <form method="POST" action="" class="mt-4 space-y-3">

                        <input type="hidden" name="reservation" value="reservation">


                        <label class="block text-xs font-semibold text-ink/60">
                            Client

                            <select
                                name="id_client"
                                required
                                class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm"
                            >

                                <option value="">Choisir un client</option>

                                <?php foreach ($clients as $cli): ?>

                                    <option
                                        value="<?= e($cli['id_client']) ?>"
                                        <?= ((string)$id_client === (string)$cli['id_client']) ? 'selected' : '' ?>
                                    >
                                        <?= e($cli['nom'] . ' ' . $cli['prenom']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </label>


                        <label class="block text-xs font-semibold text-ink/60">
                            Véhicule

                            <select
                                name="id_vehicule"
                                required
                                class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm"
                            >

                                <option value="">Choisir un véhicule</option>

                                <?php foreach ($vehicules as $veh): ?>

                                    <option
                                        value="<?= e($veh['id_vehicule']) ?>"
                                        <?= ((string)$id_vehicule === (string)$veh['id_vehicule']) ? 'selected' : '' ?>
                                    >
                                        <?= e($veh['marque'] . ' ' . $veh['modele'] . ' - ' . $veh['immatriculation']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </label>


                        <div class="grid grid-cols-2 gap-3">

                            <label class="block text-xs font-semibold text-ink/60">
                                Début

                                <input
                                    name="date_debut"
                                    type="date"
                                    required
                                    value="<?= e($date_debut) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                            <label class="block text-xs font-semibold text-ink/60">
                                Fin

                                <input
                                    name="date_fin"
                                    type="date"
                                    required
                                    value="<?= e($date_fin) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                        </div>


                        <div class="grid grid-cols-2 gap-3">

                            <label class="block text-xs font-semibold text-ink/60">
                                Prix / jour (DH)

                                <input
                                    name="prix_jour"
                                    type="number"
                                    min="0.01"
                                    step="0.01"
                                    required
                                    value="<?= e($prix_jour) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                            <label class="block text-xs font-semibold text-ink/60">
                                Caution (DH)

                                <input
                                    name="caution"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    value="<?= e($caution) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                        </div>


                        <label class="block text-xs font-semibold text-ink/60">
                            Statut

                            <select
                                name="statut"
                                class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm"
                            >

                                <option value="confirmee">Confirmée</option>
                                <option value="en_attente">En attente</option>
                                <option value="annulee">Annulée</option>

                            </select>
                        </label>


                        <?php if (!empty($errormessag)): ?>
                            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700">
                                <?= e($errormessag) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($succsesmessag)): ?>
                            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-700">
                                <?= e($succsesmessag) ?>
                            </div>
                        <?php endif; ?>


                        <button
                            type="submit"
                            class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
                        >
                            Enregistrer la réservation
                        </button>

                    </form>

                </details>


                <!-- ================================= -->
                <!-- ADD MAINTENANCE -->
                <!-- ================================= -->

                <details class="rounded-xl border border-black/[0.08] p-4">

                    <summary class="cursor-pointer font-bold text-forest">
                        Ajouter un entretien
                    </summary>

                    <form method="POST" action="" class="mt-4 space-y-3">

                        <input type="hidden" name="entretient" value="maintenance">


                        <label class="block text-xs font-semibold text-ink/60">
                            Véhicule

                            <select
                                name="id_vehicule"
                                required
                                class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm"
                            >

                                <option value="">Choisir un véhicule</option>

                                <?php foreach ($vehicules as $veh): ?>

                                    <option value="<?= e($veh['id_vehicule']) ?>">
                                        <?= e($veh['marque'] . ' ' . $veh['modele'] . ' - ' . $veh['immatriculation']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </label>


                        <label class="block text-xs font-semibold text-ink/60">
                            Date prévue

                            <input
                                name="date_entretien"
                                type="date"
                                required
                                value="<?= e($date_entretien) ?>"
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                            >
                        </label>


                        <label class="block text-xs font-semibold text-ink/60">
                            Détail

                            <input
                                name="description"
                                required
                                value="<?= e($description) ?>"
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                            >
                        </label>


                        <?php if (!empty($errormesage)): ?>
                            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700">
                                <?= e($errormesage) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($succsesmesage)): ?>
                            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-700">
                                <?= e($succsesmesage) ?>
                            </div>
                        <?php endif; ?>


                        <button
                            type="submit"
                            class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
                        >
                            Enregistrer l’entretien
                        </button>

                    </form>

                </details>


                <!-- ================================= -->
                <!-- ADD PAYMENT -->
                <!-- ================================= -->

                <details class="rounded-xl border border-black/[0.08] p-4">

                    <summary class="cursor-pointer font-bold text-forest">
                        Ajouter un paiement
                    </summary>

                    <form method="POST" action="" class="mt-4 space-y-3">

                        <input type="hidden" name="paiement" value="payment">


                        <label class="block text-xs font-semibold text-ink/60">
                            Réservation

                            <select
                                name="id_reservation"
                                required
                                class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm"
                            >

                                <option value="">Choisir une réservation</option>

                                <?php foreach ($reservations as $res): ?>

                                    <option value="<?= e($res['id_reservation']) ?>">
                                        <?= e($res['id_reservation'] . ' - ' . $res['statut']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </label>


                        <label class="block text-xs font-semibold text-ink/60">
                            Date du paiement

                            <input
                                name="date_paiement"
                                type="date"
                                required
                                value="<?= e($date_paiement) ?>"
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                            >
                        </label>


                        <label class="block text-xs font-semibold text-ink/60">
                            Montant (DH)

                            <input
                                name="montant"
                                type="number"
                                min="0.01"
                                step="0.01"
                                required
                                value=""
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                            >
                        </label>


                        <?php if (!empty($err)): ?>
                            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700">
                                <?= e($err) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($succ)): ?>
                            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-700">
                                <?= e($succ) ?>
                            </div>
                        <?php endif; ?>


                        <button
                            type="submit"
                            class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
                        >
                            Enregistrer le paiement
                        </button>

                    </form>

                </details>

            </div>

        </section>

        <!-- ================================= -->
        <!-- CLIENT TABLE -->
        <!-- ================================= -->


<section id="clien" class=" mt-6 rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
    <div id="cli-mod" class="hidden">
                     <form method="POST" action="" class=" mt-4 space-y-3">
                        <h1 class="text-xl font-bold">modifier</h1>

                        <input type="hidden" name="client" value="client">

                        <div id="add-client" class="grid grid-cols-2 gap-3">

                            <label class="block text-xs font-semibold text-ink/60">
                                Prénom

                                <input
                                    name="prenom"
                                    required
                                    value="<?= e($prenom) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                            <label class="block text-xs font-semibold text-ink/60">
                                Nom

                                <input
                                    name="nom"
                                    required
                                    value="<?= e($nom) ?>"
                                    class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                                >
                            </label>

                        </div>


                        <label class="block text-xs font-semibold text-ink/60">
                            Téléphone

                            <input
                                name="telephone"
                                type="tel"
                                required
                                value="<?= e($telephone) ?>"
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                            >
                        </label>


                        <label class="block text-xs font-semibold text-ink/60">
                            E-mail

                            <input
                                name="email"
                                type="email"
                                required
                                value="<?= e($email) ?>"
                                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm"
                            >
                        </label>


                        <?php if (!empty($errormessage)): ?>
                            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700">
                                <?= e($errormessage) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($succsesmessage)): ?>
                            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-700">
                                <?= e($succsesmessage) ?>
                            </div>
                        <?php endif; ?>


                        <button
                            type="submit"
                            class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
                        >
                            Enregistrer le client
                        </button>

                    </form>  
    </div>
                   
    <div id="cli-info" class="">
                      <h2 class="mb-4 font-display text-lg font-extrabold">
        les clients
        </h2>

        <!-- Scroll container -->
            <div class="max-h-[500px] overflow-auto rounded-xl border border-black/5
                [&::-webkit-scrollbar]:w-2
                [&::-webkit-scrollbar]:h-2
                [&::-webkit-scrollbar-track]:bg-gray-100
                [&::-webkit-scrollbar-thumb]:rounded-full
                [&::-webkit-scrollbar-thumb]:bg-forest
                [&::-webkit-scrollbar-thumb:hover]:bg-[#164735]">

        <table class="w-full min-w-[900px] text-left text-sm">

            <thead class="sticky top-0 z-10 border-b bg-[#f5f7f4] text-ink/60">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3">Nom</th>
                    <th class="p-3">Prenom</th>
                    <th class="p-3">telephone</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>

          <?php foreach ($clients as $veh): ?>

       <tr class="border-b border-black/5 transition hover:bg-[#f5f7f4]">

        <td class="p-3"><?= e($veh['id_client']) ?></td>
        <td class="p-3"><?= e($veh['nom']) ?></td>
        <td class="p-3"><?= e($veh['prenom']) ?></td>
        <td class="p-3"><?= e($veh['telephone']) ?></td>
        <td class="p-3"><?= e($veh['email']) ?></td>

        <td class="p-3">
            <div class="flex items-center gap-2">

                <!-- Delete form -->
                <form method="POST" class="flex items-center gap-2">

                    <input type="hidden" name="form_type" value="client">
                    <input type="hidden" name="id_client" value="<?= e($veh['id_client']) ?>">

                    <button
                        type="button"
                        onclick="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.nextElementSibling.classList.remove('hidden');"
                        class="whitespace-nowrap rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Supprimer
                    </button>

                    <!-- Confirm -->
                    <button
                        type="submit"
                        name="action"
                        value="delete"
                        class="hidden whitespace-nowrap rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Confirmer
                    </button>

                    <!-- Cancel -->
                    <button
                        type="button"
                        onclick="this.previousElementSibling.classList.add('hidden'); this.classList.add('hidden'); this.previousElementSibling.previousElementSibling.classList.remove('hidden');"
                        class="hidden whitespace-nowrap rounded-lg bg-gray-500 px-3 py-2 text-xs font-bold text-white hover:bg-gray-700">
                        Annuler
                    </button>

                </form>

                <!-- Edit -->

                        <button
                           class="cli-edit whitespace-nowrap rounded-lg bg-blue-500 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700"
                           data-type="client"
                           data-id="<?= e($veh['id_client']) ?>"
                           data-nom="<?= e($veh['nom']) ?>"
                           data-prenom="<?= e($veh['prenom']) ?>"
                           data-telephone="<?= e($veh['telephone']) ?>"
                           data-email="<?= e($veh['email']) ?>"
                           type="button"
                          >
                             Modifier
                        </button>
               

            </div>
        </td>

     </tr>

      <?php endforeach; ?>

                <?php if (empty($liste_vehicules)): ?>
                    <tr>
                        <td colspan="6" class="p-6 text-center text-ink/50">
                            Aucun véhicule trouvé.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
       </div>

       <p class="mt-3 text-xs text-ink/50">
        Faites défiler le tableau pour voir plus de véhicules.
       </p>
    </div>

    

</section>


        <!-- ================================= -->
        <!-- VEHICLES TABLE -->
        <!-- ================================= -->


<section id="fleet" class="mt-6 rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

    <h2 class="mb-4 font-display text-lg font-extrabold">
        Parc automobile
    </h2>

    <!-- VEHICLE TABLE -->
    <div id="client-tabel" class="max-h-[500px] overflow-auto rounded-xl border border-black/5
                [&::-webkit-scrollbar]:w-2
                [&::-webkit-scrollbar]:h-2
                [&::-webkit-scrollbar-track]:bg-gray-100
                [&::-webkit-scrollbar-thumb]:rounded-full
                [&::-webkit-scrollbar-thumb]:bg-forest
                [&::-webkit-scrollbar-thumb:hover]:bg-[#164735]">

        <table class="w-full min-w-[900px] text-left text-sm">

            <thead class="sticky top-0 z-10 border-b bg-[#f5f7f4] text-ink/60">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3">Marque</th>
                    <th class="p-3">Modèle</th>
                    <th class="p-3">Immatriculation</th>
                    <th class="p-3">Prix / jour</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($liste_vehicules as $veh): ?>

                    <tr class="border-b border-black/5 transition hover:bg-[#f5f7f4]">

                        <td class="p-3"><?= e($veh['id_vehicule']) ?></td>
                        <td class="p-3"><?= e($veh['marque']) ?></td>
                        <td class="p-3"><?= e($veh['modele']) ?></td>
                        <td class="p-3"><?= e($veh['immatriculation']) ?></td>

                        <td class="p-3">
                            <?= number_format($veh['prix_jour'] / 100, 2, ',', '') ?> DH
                        </td>

        <td class="p-3">
            <div class="flex items-center gap-2">

                <!-- Delete form -->
                <form method="POST" class="flex items-center gap-2">

                    <input type="hidden" name="form_type" value="vehicle">
                    <input type="hidden" name="id_vehicule" value="<?= e($veh['id_vehicule']) ?>">

                    <button
                        type="button"
                        onclick="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.nextElementSibling.classList.remove('hidden');"
                        class="whitespace-nowrap rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Supprimer
                    </button>

                    <!-- Confirm -->
                    <button
                        type="submit"
                        name="action"
                        value="delete"
                        class="hidden whitespace-nowrap rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Confirmer
                    </button>

                    <!-- Cancel -->
                    <button
                        type="button"
                        onclick="this.previousElementSibling.classList.add('hidden'); this.classList.add('hidden'); this.previousElementSibling.previousElementSibling.classList.remove('hidden');"
                        class="hidden whitespace-nowrap rounded-lg bg-gray-500 px-3 py-2 text-xs font-bold text-white hover:bg-gray-700">
                        Annuler
                    </button>

                </form>

                <!-- Edit -->

                        <button
                           type="button"
                          class="edit-record whitespace-nowrap rounded-lg bg-blue-500 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700"
                          data-type="vehicle"
                          data-id="<?= e($veh['id_vehicule']) ?>"
                          data-marque="<?= e($veh['marque']) ?>"
                          data-modele="<?= e($veh['modele']) ?>"
                          data-immatriculation="<?= e($veh['immatriculation']) ?>"
                          data-prix_jour="<?= e($veh['prix_jour']) ?>">
                             Modifier
                        </button>
               

            </div>
        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($liste_vehicules)): ?>
                    <tr>
                        <td colspan="6" class="p-6 text-center text-ink/50">
                            Aucun véhicule trouvé.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
    </div>


    <p class="mt-3 text-xs text-ink/50">
        Faites défiler le tableau pour voir plus de véhicules.
    </p>

</section>


        <!-- ================================= -->
        <!-- RESERVATIONS TABLE -->
        <!-- ================================= -->

        
<section id="reservations" class="mt-6 rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

    <h2 class="mb-4 font-display text-lg font-extrabold">
        Réservations
    </h2>

    <!-- Scroll container -->
    <div class="max-h-[500px] overflow-auto rounded-xl border border-black/5
                [&::-webkit-scrollbar]:w-2
                [&::-webkit-scrollbar]:h-2
                [&::-webkit-scrollbar-track]:bg-gray-100
                [&::-webkit-scrollbar-thumb]:rounded-full
                [&::-webkit-scrollbar-thumb]:bg-forest
                [&::-webkit-scrollbar-thumb:hover]:bg-[#164735]">

        <table class="w-full min-w-[900px] text-left text-sm">

            <thead class="sticky top-0 z-10 border-b bg-[#f5f7f4] text-ink/60">
                <tr>
                    <th class="p-3">Référence</th>
                    <th class="p-3">Client</th>
                    <th class="p-3">Véhicule</th>
                    <th class="p-3">Début</th>
                    <th class="p-3">Fin</th>
                    <th class="p-3">Statut</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($liste_reservations as $r): ?>

                    <tr class="border-b border-black/5 transition hover:bg-[#f5f7f4]">

                        <td class="p-3">
                            <?= e($r['id_reservation']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($r['nom'] . ' ' . $r['prenom']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($r['marque'] . ' ' . $r['modele']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($r['date_debut']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($r['date_fin']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($r['statut']) ?>
                        </td>

                        <td class="p-3">
            <div class="flex items-center gap-2">

                <!-- Delete form -->
                <form method="POST" class="flex items-center gap-2">

                    <input type="hidden" name="form_type" value="reserv">
                    <input type="hidden" name="id_reservation" value="<?= e($r['id_reservation']) ?>">

                    <button
                        type="button"
                        onclick="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.nextElementSibling.classList.remove('hidden');"
                        class="whitespace-nowrap rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Supprimer
                    </button>

                    <!-- Confirm -->
                    <button
                        type="submit"
                        name="action"
                        value="delete"
                        class="hidden whitespace-nowrap rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Confirmer
                    </button>

                    <!-- Cancel -->
                    <button
                        type="button"
                        onclick="this.previousElementSibling.classList.add('hidden'); this.classList.add('hidden'); this.previousElementSibling.previousElementSibling.classList.remove('hidden');"
                        class="hidden whitespace-nowrap rounded-lg bg-gray-500 px-3 py-2 text-xs font-bold text-white hover:bg-gray-700">
                        Annuler
                    </button>

                </form>

                <!-- Edit -->

                        <button
                           type="button"
                          class="edit-record whitespace-nowrap rounded-lg bg-blue-500 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700"
                          data-type="reservation"
                          data-id="<?= e($r['id_reservation']) ?>"
                          data-id_client="<?= e($r['id_client']) ?>"
                          data-id_vehicule="<?= e($r['id_vehicule']) ?>"
                          data-date_debut="<?= e($r['date_debut']) ?>"
                          data-date_fin="<?= e($r['date_fin']) ?>"
                          data-prix_jour="<?= e($r['prix_jour']) ?>"
                          data-caution="<?= e($r['caution']) ?>"
                          data-statut="<?= e($r['statut']) ?>">
                             Modifier
                        </button>
               

            </div>
        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($liste_reservations)): ?>
                    <tr>
                        <td colspan="7" class="p-6 text-center text-ink/50">
                            Aucune réservation trouvée.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
    </div>

    <p class="mt-3 text-xs text-ink/50">
        Faites défiler le tableau pour voir plus de réservations.
    </p>

</section>



        <!-- ================================= -->
        <!-- MAINTENANCE TABLE -->
        <!-- ================================= -->

<section id="maintenance" class="mt-6 rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

    <h2 class="mb-4 font-display text-lg font-extrabold">
        Entretiens
    </h2>

    <div class="max-h-[500px] overflow-auto rounded-xl border border-black/5
                [&::-webkit-scrollbar]:w-2
                [&::-webkit-scrollbar]:h-2
                [&::-webkit-scrollbar-track]:bg-gray-100
                [&::-webkit-scrollbar-thumb]:rounded-full
                [&::-webkit-scrollbar-thumb]:bg-forest
                [&::-webkit-scrollbar-thumb:hover]:bg-[#164735]">

        <table class="w-full min-w-[900px] text-left text-sm">

            <thead class="sticky top-0 z-10 border-b bg-[#f5f7f4] text-ink/60">
                <tr>
                    <th class="p-3">Véhicule</th>
                    <th class="p-3">Immatriculation</th>
                    <th class="p-3">Date</th>
                    <th class="p-3">Description</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($liste_entretiens as $ent): ?>

                    <tr class="border-b border-black/5 transition hover:bg-[#f5f7f4]">

                        <td class="p-3">
                            <?= e($ent['marque'] . ' ' . $ent['modele']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($ent['immatriculation']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($ent['date_entretien']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($ent['description']) ?>
                        </td>

        <td class="p-3">
            <div class="flex items-center gap-2">

                <!-- Delete form -->
                <form method="POST" class="flex items-center gap-2">

                    <input type="hidden" name="form_type" value="entretien">
                    <input type="hidden" name="id_entretien" value="<?= e($ent['id_entretien']) ?>">

                    <button
                        type="button"
                        onclick="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.nextElementSibling.classList.remove('hidden');"
                        class="whitespace-nowrap rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Supprimer
                    </button>

                    <!-- Confirm -->
                    <button
                        type="submit"
                        name="action"
                        value="delete"
                        class="hidden whitespace-nowrap rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Confirmer
                    </button>

                    <!-- Cancel -->
                    <button
                        type="button"
                        onclick="this.previousElementSibling.classList.add('hidden'); this.classList.add('hidden'); this.previousElementSibling.previousElementSibling.classList.remove('hidden');"
                        class="hidden whitespace-nowrap rounded-lg bg-gray-500 px-3 py-2 text-xs font-bold text-white hover:bg-gray-700">
                        Annuler
                    </button>

                </form>

                <!-- Edit -->

                        <button
                           type="button"
                          class="edit-record whitespace-nowrap rounded-lg bg-blue-500 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700"
                          data-type="entretien"
                          data-id="<?= e($ent['id_entretien']) ?>"
                          data-id_vehicule="<?= e($ent['id_vehicule']) ?>"
                          data-date_entretien="<?= e($ent['date_entretien']) ?>"
                          data-description="<?= e($ent['description']) ?>">
                             Modifier
                        </button>
               

            </div>
        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($liste_entretiens)): ?>
                    <tr>
                        <td colspan="5" class="p-4 text-center text-ink/50">
                            Aucun entretien trouvé.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
    </div>

    <p class="mt-2 text-xs text-ink/50">
        Faites défiler le tableau pour voir plus d'entretiens.
    </p>

</section>


        <!-- ================================= -->
        <!-- payement TABLE -->
        <!-- ================================= -->

<section id="paiement" class="mt-6 rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

    <h2 class="mb-4 font-display text-lg font-extrabold">
        Paiements
    </h2>

    <div class="max-h-[500px] overflow-auto rounded-xl border border-black/5
                [&::-webkit-scrollbar]:w-2
                [&::-webkit-scrollbar]:h-2
                [&::-webkit-scrollbar-track]:bg-gray-100
                [&::-webkit-scrollbar-thumb]:rounded-full
                [&::-webkit-scrollbar-thumb]:bg-forest
                [&::-webkit-scrollbar-thumb:hover]:bg-[#164735]">

        <table class="w-full min-w-[900px] text-left text-sm">

            <thead class="sticky top-0 z-10 border-b bg-[#f5f7f4] text-ink/60">
                <tr>
                    <th class="p-3">Réservation</th>
                    <th class="p-3">Montant</th>
                    <th class="p-3">Date du paiement</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($liste_paiement as $ent): ?>

                    <tr class="border-b border-black/5 transition hover:bg-[#f5f7f4]">

                        <td class="p-3">
                            <?= e($ent['id_reservation']) ?>
                        </td>

                        <td class="p-3">
                            <?= number_format((float) $ent['montant'] / 100, 2, ',', '') ?> DH
                        </td>

                        <td class="p-3">
                            <?= e($ent['date_paiement']) ?>
                        </td>

        <td class="p-3">
            <div class="flex items-center gap-2">

                <!-- Delete form -->
                <form method="POST" class="flex items-center gap-2">

                    <input type="hidden" name="form_type" value="paiement">
                    <input type="hidden" name="id_paiement" value="<?= e($ent['id_paiement']) ?>">

                    <button
                        type="button"
                        onclick="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.nextElementSibling.classList.remove('hidden');"
                        class="whitespace-nowrap rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Supprimer
                    </button>

                    <!-- Confirm -->
                    <button
                        type="submit"
                        name="action"
                        value="delete"
                        class="hidden whitespace-nowrap rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                        Confirmer
                    </button>

                    <!-- Cancel -->
                    <button
                        type="button"
                        onclick="this.previousElementSibling.classList.add('hidden'); this.classList.add('hidden'); this.previousElementSibling.previousElementSibling.classList.remove('hidden');"
                        class="hidden whitespace-nowrap rounded-lg bg-gray-500 px-3 py-2 text-xs font-bold text-white hover:bg-gray-700">
                        Annuler
                    </button>

                </form>

                <!-- Edit -->

                        <button
                           type="button"
                          class="edit-record whitespace-nowrap rounded-lg bg-blue-500 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700"
                          data-type="paiement"
                          data-id="<?= e($ent['id_paiement']) ?>"
                          data-id_reservation="<?= e($ent['id_reservation']) ?>"
                          data-montant="<?= e($ent['montant']) ?>"
                          data-date_paiement="<?= e($ent['date_paiement']) ?>">
                             Modifier
                        </button>
               

            </div>
        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($liste_paiement)): ?>
                    <tr>
                        <td colspan="4" class="p-4 text-center text-ink/50">
                            Aucun entretien trouvé.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
    </div>

    <p class="mt-2 text-xs text-ink/50">
        Faites défiler le tableau pour voir plus de paiements.
    </p>

</section>

    </main>

</div>


<!-- ================================= -->
<!-- JAVASCRIPT -->
<!-- ================================= -->

<div id="edit-dialog" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <form id="edit-form" method="POST" class="w-full max-w-lg space-y-4 rounded-2xl bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <h2 id="edit-title" class="text-xl font-bold">Modifier</h2>
            <button id="edit-close" type="button" class="rounded-lg px-3 py-1 text-xl text-gray-500 hover:bg-gray-100" aria-label="Fermer">&times;</button>
        </div>
        <input id="edit-type" type="hidden" name="record_type">
        <input id="edit-id" type="hidden" name="record_id">
        <div id="edit-fields" class="grid gap-3 sm:grid-cols-2"></div>
        <div class="flex justify-end gap-2">
            <button id="edit-cancel" type="button" class="rounded-lg bg-gray-100 px-4 py-2 font-semibold hover:bg-gray-200">Annuler</button>
            <button type="submit" class="rounded-lg bg-forest px-4 py-2 font-bold text-white hover:bg-[#164735]">Enregistrer</button>
        </div>
    </form>
</div>

<script>

    // Display today's date
    const todayLabel = document.getElementById("today-label");

    if (todayLabel) {
        todayLabel.textContent = new Date().toLocaleDateString("fr-FR", {
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric"
        });
    }

    // Mobile menu
    const menuToggle = document.getElementById("menu-toggle");
    const dashboardNav = document.getElementById("dashboard-nav");
    const dashboardLinks = document.querySelectorAll('.dashboard-link');

    function setActiveDashboardLink(activeLink) {
        dashboardLinks.forEach(link => {
            link.classList.remove('bg-white/10', 'border-white/10', 'text-white', 'font-bold', 'shadow-sm');
            link.classList.add('border-transparent', 'text-white/65');
            if (link === activeLink) {
                link.classList.remove('border-transparent', 'text-white/65');
                link.classList.add('bg-white/10', 'border-white/10', 'text-white', 'font-bold', 'shadow-sm');
            }
        });
    }

    dashboardLinks.forEach(link => {
        link.addEventListener('click', () => setActiveDashboardLink(link));
    });

    const selectedLink = [...dashboardLinks].find(link => link.getAttribute('href') === window.location.hash);
    setActiveDashboardLink(selectedLink || dashboardLinks[0]);

    if (menuToggle && dashboardNav) {

        menuToggle.addEventListener("click", () => {
            dashboardNav.classList.toggle("hidden");
            dashboardNav.classList.toggle("grid");
        });

    }

    const client = document.getElementById('supprimer-client');
    const confirm = document.getElementById('confirme-client');
    const annule = document.getElementById('annule-client');

    if (client && confirm && annule) {
        client.addEventListener('click', () => {
            confirm.classList.remove('hidden');
            annule.classList.remove('hidden');
            client.classList.add('hidden');
        });

        annule.addEventListener('click', () => {
            confirm.classList.add('hidden');
            annule.classList.add('hidden');
            client.classList.remove('hidden');
        });
    }

    const mod = document.getElementById('cli-mod');
    const info = document.getElementById('cli-info');

    if (mod && info) {
        document.querySelectorAll('.cli-edit').forEach(button => {
            button.addEventListener('click', () => {
                openEditForm(button);
            });
        });
    }

    const editDialog = document.getElementById('edit-dialog');
    const editFields = document.getElementById('edit-fields');
    const clientsForEdit = <?= json_encode($clients, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const vehiclesForEdit = <?= json_encode($liste_vehicules, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const reservationsForEdit = <?= json_encode($reservations, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const editDefinitions = {
        client: [['nom', 'Nom'], ['prenom', 'Prénom'], ['telephone', 'Téléphone'], ['email', 'E-mail', 'email']],
        vehicle: [['marque', 'Marque'], ['modele', 'Modèle'], ['immatriculation', 'Immatriculation'], ['prix_jour', 'Prix par jour', 'number']],
        reservation: [['id_client', 'Client', 'client-select'], ['id_vehicule', 'Véhicule', 'vehicle-select'], ['date_debut', 'Date de début', 'date'], ['date_fin', 'Date de fin', 'date'], ['prix_jour', 'Prix par jour', 'number'], ['caution', 'Caution', 'number'], ['statut', 'Statut']],
        entretien: [['id_vehicule', 'Véhicule', 'vehicle-select'], ['date_entretien', 'Date', 'date'], ['description', 'Description']],
        paiement: [['id_reservation', 'Réservation', 'reservation-select'], ['date_paiement', 'Date du paiement', 'date'], ['montant', 'Montant', 'number']]
    };

    function openEditForm(button) {
        const type = button.dataset.type;
        const fields = editDefinitions[type];
        if (!fields || !editDialog || !editFields) return;

        document.getElementById('edit-type').value = type;
        document.getElementById('edit-id').value = button.dataset.id;
        document.getElementById('edit-title').textContent = `Modifier ${type}`;
        editFields.replaceChildren();

        fields.forEach(([name, label, inputType = 'text']) => {
            const wrapper = document.createElement('label');
            wrapper.className = 'block text-sm font-semibold text-ink/70';
            wrapper.textContent = label;
            let input;
            if (inputType === 'client-select' || inputType === 'vehicle-select' || inputType === 'reservation-select') {
                input = document.createElement('select');
                let options;
                if (inputType === 'client-select') options = clientsForEdit;
                else if (inputType === 'vehicle-select') options = vehiclesForEdit;
                else options = reservationsForEdit;
                options.forEach(option => {
                    const item = document.createElement('option');
                    if (inputType === 'client-select') {
                        item.value = option.id_client;
                        item.textContent = `${option.nom} ${option.prenom}`;
                    } else if (inputType === 'vehicle-select') {
                        item.value = option.id_vehicule;
                        item.textContent = `${option.marque} ${option.modele} — ${option.immatriculation}`;
                    } else {
                        item.value = option.id_reservation;
                        item.textContent = `${option.id_reservation} - ${option.statut}`;
                    }
                    input.appendChild(item);
                });
            } else {
                input = document.createElement('input');
                input.type = inputType;
            }
            input.name = name;
            input.required = true;
            input.value = button.dataset[name] ?? '';
            input.className = 'mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm';
            wrapper.appendChild(input);
            editFields.appendChild(wrapper);
        });

        editDialog.classList.remove('hidden');
        editDialog.classList.add('flex');
    }

    document.querySelectorAll('.edit-record').forEach(button => {
        button.addEventListener('click', () => openEditForm(button));
    });

    function closeEditForm() {
        editDialog.classList.add('hidden');
        editDialog.classList.remove('flex');
    }
    document.getElementById('edit-close').addEventListener('click', closeEditForm);
    document.getElementById('edit-cancel').addEventListener('click', closeEditForm);

    
</script>

</body>
</html>








