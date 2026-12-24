
<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/creat.php';

// =====================================
// DASHBOARD STATISTICS
// =====================================

// Total vehicles
$total_vehicules = (int) $pdo
    ->query("SELECT COUNT(*) FROM vehicule")
    ->fetchColumn();

// Available vehicles today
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
                class="grid h-10 w-10 place-items-center rounded-xl border border-white/15 lg:hidden"
            >
                ☰
            </button>

        </div>

        <p class="mb-3 mt-8 text-[10px] font-bold uppercase tracking-[0.18em] text-white/40">
            Menu
        </p>

        <nav id="dashboard-nav" class="hidden grid-cols-2 gap-2 lg:flex lg:flex-col">

            <a href="#overview" class="rounded-xl bg-white/10 px-3 py-3 text-sm font-bold">
                ▦ Vue d’ensemble
            </a>

            <a href="#fleet" class="rounded-xl px-3 py-3 text-sm text-white/65 hover:bg-white/10">
                ◉ Parc automobile
            </a>

            <a href="#reservations" class="rounded-xl px-3 py-3 text-sm text-white/65 hover:bg-white/10">
                ▤ Réservations
            </a>

            <a href="#maintenance" class="rounded-xl px-3 py-3 text-sm text-white/65 hover:bg-white/10">
                ⚙ Entretiens
            </a>

            <a href="#admin-actions" class="rounded-xl px-3 py-3 text-sm text-white/65 hover:bg-white/10">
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


            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">


                <!-- ================================= -->
                <!-- ADD CLIENT -->
                <!-- ================================= -->

                <details class="rounded-xl border border-black/[0.08] p-4">

                    <summary class="cursor-pointer font-bold text-forest">
                        Ajouter un client
                    </summary>

                    <form method="POST" action="" class="mt-4 space-y-3">

                        <input type="hidden" name="client" value="client">

                        <div class="grid grid-cols-2 gap-3">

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


<section id="fleet" class="mt-6 rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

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

                        <td class="p-3">
                            <?= e($veh['id_client']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($veh['nom']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($veh['prenom']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($veh['telephone']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($veh['email']) ?>
                        </td>

                        <td class="p-3">
                            <div class="flex items-center gap-2">

                                <!-- Delete -->
                                <form method="POST">
                                    <input type="hidden" name="form_type" value="vehicle">
                                    <input type="hidden" name="id_client" value="<?= e($veh['id_client']) ?>">

                                    <button
                                        type="submit"
                                        name="action"
                                        value="delete"
                                        class="whitespace-nowrap rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-700">
                                        Supprimer
                                    </button>
                                </form>

                                <!-- Edit -->
                                <form method="POST">
                                    <input type="hidden" name="form_type" value="vehicle">
                                    <input type="hidden" name="id_client" value="<?= e($veh['id_client']) ?>">

                                    <button
                                        type="submit"
                                        name="action"
                                        value="edit"
                                        class="whitespace-nowrap rounded-lg bg-blue-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-blue-700">
                                        Modifier
                                    </button>
                                </form>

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
        <!-- VEHICLES TABLE -->
        <!-- ================================= -->


<section id="fleet" class="mt-6 rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">

    <h2 class="mb-4 font-display text-lg font-extrabold">
        Parc automobile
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

                        <td class="p-3">
                            <?= e($veh['id_vehicule']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($veh['marque']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($veh['modele']) ?>
                        </td>

                        <td class="p-3">
                            <?= e($veh['immatriculation']) ?>
                        </td>

                        <td class="p-3">
                            <?= number_format($veh['prix_jour'] / 100, 2, ',', '') ?> DH
                        </td>

                        <td class="p-3">
                            <div class="flex items-center gap-2">

                                <!-- Delete -->
                                <form method="POST">
                                    <input type="hidden" name="form_type" value="vehicle">
                                    <input type="hidden" name="id_vehicule" value="<?= e($veh['id_vehicule']) ?>">

                                    <button
                                        type="submit"
                                        name="action"
                                        value="delete"
                                        class="whitespace-nowrap rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-700">
                                        Supprimer
                                    </button>
                                </form>

                                <!-- Edit -->
                                <form method="POST">
                                    <input type="hidden" name="form_type" value="vehicle">
                                    <input type="hidden" name="id_vehicule" value="<?= e($veh['id_vehicule']) ?>">

                                    <button
                                        type="submit"
                                        name="action"
                                        value="edit"
                                        class="whitespace-nowrap rounded-lg bg-blue-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-blue-700">
                                        Modifier
                                    </button>
                                </form>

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

                                <!-- Delete button -->
                                <form method="POST">
                                    <input type="hidden" name="form_type" value="reservation">
                                    <input type="hidden" name="id_reservation" value="<?= e($r['id_reservation']) ?>">

                                    <button
                                        type="submit"
                                        name="action"
                                        value="delete"
                                        class="whitespace-nowrap rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-700">
                                        Supprimer
                                    </button>
                                </form>

                                <!-- Edit button -->
                                <form method="POST">
                                    <input type="hidden" name="form_type" value="reservation">
                                    <input type="hidden" name="id_reservation" value="<?= e($r['id_reservation']) ?>">

                                    <button
                                        type="submit"
                                        name="action"
                                        value="edit"
                                        class="whitespace-nowrap rounded-lg bg-blue-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-blue-700">
                                        Modifier
                                    </button>
                                </form>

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

                                <!-- Supprimer -->
                                <form method="POST">
                                    <input type="hidden" name="form_type" value="maintenance">
                                    <input type="hidden" name="id_entretien" value="<?= e($ent['id_entretien']) ?>">

                                    <button type="submit" name="action" value="delete"
                                        class="rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                                        Supprimer
                                    </button>
                                </form>

                                <!-- Modifier -->
                                <form method="POST">
                                    <input type="hidden" name="form_type" value="maintenance">
                                    <input type="hidden" name="id_entretien" value="<?= e($ent['id_entretien']) ?>">

                                    <button type="submit" name="action" value="edit"
                                        class="rounded-lg bg-blue-500 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700">
                                        Modifier
                                    </button>
                                </form>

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

    </main>

</div>


<!-- ================================= -->
<!-- JAVASCRIPT -->
<!-- ================================= -->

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

    if (menuToggle && dashboardNav) {

        menuToggle.addEventListener("click", () => {
            dashboardNav.classList.toggle("hidden");
            dashboardNav.classList.toggle("grid");
        });

    }

</script>

</body>
</html>








