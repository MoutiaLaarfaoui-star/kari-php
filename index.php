<?php 
require_once __DIR__ . '/config/db.php';

require_once __DIR__ . '/config/creat.php';

require_once __DIR__ . '/config/v.php';

$stmt = $pdo->query("SELECT COUNT(*) AS total FROM vehicule");

$total = $stmt->fetch();

$dispo = $pdo->query("SELECT v.*
FROM vehicule v
WHERE NOT EXISTS (
    SELECT 1
    FROM reservation r
    WHERE r.id_vehicule = v.id_vehicule
      AND r.statut IN ('confirmee', 'en_cours')
      AND CURDATE() BETWEEN r.date_debut AND r.date_fin
);");

$dis = $dispo->fetchAll();

$total_dispo = count($dis);

$paiment = $pdo->query("SELECT
    SUM(montant)
FROM paiement");

$montant = $paiment->fetchColumn();

$vation = $pdo->query("SELECT COUNT(*) AS total FROM reservation");

$res = $vation->fetch();


?>


<!doctype html>
<html lang="fr" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Tableau de bord de gestion de la flotte Routia." />
    <title>Tableau de bord — kari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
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
      <aside class="bg-ink px-5 py-6 text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:overflow-y-auto">
        <div class="flex items-center justify-between">
          <a href="./index.html" class="flex items-center gap-3" aria-label="Routia, retour au site">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-lime font-display text-lg font-extrabold text-forest">K.</span>
            <span>
              <span class="block font-display text-lg font-extrabold">KARI</span>
              <span class="block text-xs text-white/50">Gestion de flotte</span>
            </span>
          </a>
          <button
            id="menu-toggle"
            type="button"
            class="grid h-10 w-10 place-items-center rounded-xl border border-white/15 text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-lime lg:hidden"
            aria-label="Ouvrir le menu"
            aria-expanded="false"
            aria-controls="dashboard-nav"
          >
            <svg data-menu-icon="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
            <svg data-menu-icon="close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </button>
        </div>

        <p class="mb-3 mt-8 hidden text-[10px] font-bold uppercase tracking-[0.18em] text-white/40 lg:block">Menu</p>
        <nav id="dashboard-nav" class="mt-4 hidden grid-cols-2 gap-2 lg:mt-0 lg:flex lg:flex-col" aria-label="Navigation du tableau de bord">
          <a href="#overview" class="flex items-center gap-2 rounded-xl bg-white/10 px-3 py-3 text-sm font-bold text-white">
            <span aria-hidden="true">▦</span> Vue d’ensemble
          </a>
          <a href="#fleet" class="flex items-center gap-2 rounded-xl px-3 py-3 text-sm font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">
            <span aria-hidden="true">◉</span> Parc automobile
          </a>
          <a href="#reservations" class="flex items-center gap-2 rounded-xl px-3 py-3 text-sm font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">
            <span aria-hidden="true">▤</span> Réservations
          </a>
          <a href="#maintenance" class="flex items-center gap-2 rounded-xl px-3 py-3 text-sm font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">
            <span aria-hidden="true">⚙</span> Entretiens
          </a>
          <a href="#admin-actions" class="flex items-center gap-2 rounded-xl px-3 py-3 text-sm font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">
            <span aria-hidden="true">＋</span> Administration
          </a>
        </nav>

        <div class="mt-auto hidden rounded-2xl border border-white/10 bg-white/[0.04] p-4 lg:block">
          <p class="text-xs font-bold text-lime">Mode local</p>
          <p class="mt-2 text-xs leading-5 text-white/55">Les ajouts sont conservés dans ce navigateur, sans synchronisation serveur.</p>
        </div>
      </aside>

      <main id="overview" class="min-w-0 px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
          <div>
            <p class="text-sm font-semibold text-ink/50">Bonjour, bienvenue dans votre espace</p>
            <h1 class="mt-1 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">Tableau de bord</h1>
          </div>
          <div class="flex items-center gap-3">
            <p id="today-label" class="text-sm font-semibold text-ink/60"></p>
           </div>
        </header>

        <section class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-5" aria-label="Indicateurs clés">
          <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
              <p class="text-sm font-semibold text-ink/55">Véhicules au total</p>
              <span class="grid h-9 w-9 place-items-center rounded-xl bg-mint text-forest" aria-hidden="true">◉</span>
            </div>
            <p id="fleet-count" class="mt-4 font-display text-3xl font-extrabold"><?= htmlspecialchars($total['total']) ?></p>
            <p class="mt-1 text-xs text-ink/45">Dans le parc automobile</p>
          </article>
          <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
              <p class="text-sm font-semibold text-ink/55">Disponibles aujourd’hui</p>
              <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#e8f5e9] text-[#388e55]" aria-hidden="true">✓</span>
            </div>
            <p id="available-count" class="mt-4 font-display text-3xl font-extrabold"><?= htmlspecialchars($total_dispo) ?></p>
            <p class="mt-1 text-xs text-ink/45">Selon les réservations et entretiens</p>
          </article>
          <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
              <p class="text-sm font-semibold text-ink/55">Locations actives</p>
              <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#fff3df] text-[#b57b1a]" aria-hidden="true">↗</span>
            </div>
            <p id="active-count" class="mt-4 font-display text-3xl font-extrabold"><?= htmlspecialchars($total['total'] - $total_dispo) ?></p>
            <p class="mt-1 text-xs text-ink/45">En cours ou prévues aujourd’hui</p>
          </article>
          <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
              <p class="text-sm font-semibold text-ink/55">reservation</p>
              <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#e8f0ff] text-[#4265a7]" aria-hidden="true">◎</span>
            </div>
            <p id="client-count" class="mt-4 font-display text-3xl font-extrabold"><?= htmlspecialchars($res['total']) ?></p>
            <p class="mt-1 text-xs text-ink/45">total des reservations</p>
          </article>
          <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
              <p class="text-sm font-semibold text-ink/55">Paiements enregistrés</p>
              <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f0eafe] text-[#7752b5]" aria-hidden="true">DH</span>
            </div>
            <p id="payment-total" class="mt-4 font-display text-3xl font-extrabold"><?= htmlspecialchars($montant / 100) ?> DH</p>
            <p class="mt-1 text-xs text-ink/45">Somme des montants numériques</p>
          </article>
        </section> 


        
        <section id="admin-actions" class="mt-6 rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm sm:p-6">
          <div class="mb-4">
            <h2 class="font-display text-lg font-extrabold">Administration</h2>
            <p class="mt-1 text-sm leading-6 text-ink/55">Ajoute des clients, véhicules, réservations, entretiens ou paiements.</p>
          </div>
 <?php if (!empty($errormessage)): ?>
    <p class="mb-4 text-sm font-semibold text-red-600">
        <?= htmlspecialchars($errormessage) ?>
    </p>
<?php endif; ?>

<?php if (!empty($err)): ?>
        <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700">
            <?= htmlspecialchars($err) ?>
        </div>
    <?php endif; ?>

<?php if (!empty($succ)): ?>
        <div class="rounded-lg bg-green-100 p-3 text-sm text-green-700">
            <?= htmlspecialchars($succ) ?>
        </div>
    <?php endif; ?>

<?php if (!empty($succsesmessage)): ?>
    <p class="mb-4 text-sm font-semibold text-green-600">
        <?= htmlspecialchars($succsesmessage) ?>
    </p>
<?php endif; ?>
<?php if (!empty($errormessag)): ?>
    <p class="mb-4 text-sm font-semibold text-red-600">
        <?= htmlspecialchars($errormessag) ?>
    </p>
<?php endif; ?>

<?php if (!empty($succsesmessag)): ?>
    <p class="mb-4 text-sm font-semibold text-green-600">
        <?= htmlspecialchars($succsesmessag) ?>
    </p>
<?php endif; ?>
<?php if (!empty($errormesage)): ?>
    <p class="mb-4 text-sm font-semibold text-red-600">
        <?= htmlspecialchars($errormesage) ?>
    </p>
<?php endif; ?>

<?php if (!empty($succsesmesage)): ?>
    <p class="mb-4 text-sm font-semibold text-green-600">
        <?= htmlspecialchars($succsesmesage) ?>
    </p>
<?php endif; ?>
          <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs leading-5 text-[#795416]">
            Prototype local : les données restent dans ce navigateur, sans compte ni sauvegarde serveur. N’y stocke pas de données sensibles réelles. Aucun numéro de carte n’est demandé ou enregistré.
          </div>
          <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            <details class="rounded-xl border border-black/[0.08] p-4">
              <summary class="cursor-pointer font-bold text-forest">Ajouter un client</summary>
              
<form id="client-form" method="POST" action="" class="mt-4 space-y-3">

    <div class="grid grid-cols-2 gap-3">

        <label class="block text-xs font-semibold text-ink/60">
            Prénom
            <input
                name="prenom"
                required
                value="<?= htmlspecialchars($prenom) ?>"
                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
            />
        </label>

        <label class="block text-xs font-semibold text-ink/60">
            Nom
            <input
                name="nom"
                required
                value="<?= htmlspecialchars($nom) ?>"
                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
            />
        </label>

    </div>

    <label class="block text-xs font-semibold text-ink/60">
        Téléphone
        <input
            name="telephone"
            type="tel"
            required
            value="<?= htmlspecialchars($telephone) ?>"
            class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
        />
    </label>

    <label class="block text-xs font-semibold text-ink/60">
        E-mail
        <input
            name="email"
            type="email"
            required
            value="<?= htmlspecialchars($email) ?>"
            class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
        />
    </label>

    <button
        class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
        type="submit">
        Enregistrer le client
    </button>

</form>

            </details>

            <details class="rounded-xl border border-black/[0.08] p-4">
              <summary class="cursor-pointer font-bold text-forest">Ajouter une voiture</summary>
              
<form id="vehicle-form" class="mt-4 space-y-3" method="POST" action="">

    <label class="block text-xs font-semibold text-ink/60">
        Immatriculation
        <input
            name="immatriculation"
            required
            class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm uppercase outline-none focus:border-forest"
            value="<?= htmlspecialchars($immatriculation) ?>"
        />
    </label>

    <div class="grid grid-cols-2 gap-3">
        <label class="block text-xs font-semibold text-ink/60">
            Marque
            <input
                name="marque"
                required
                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
                value="<?= htmlspecialchars($marque) ?>"
            />
        </label>

        <label class="block text-xs font-semibold text-ink/60">
            Modèle
            <input
                name="modele"
                required
                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
                value="<?= htmlspecialchars($modele) ?>"
            />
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
            class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
            value="<?= htmlspecialchars($prix_jour) ?>"
                    />
               </label>

                    <button
                        class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
                         type="submit">
                           Enregistrer la voiture
                    </button>

</form>

            </details>

            <details class="rounded-xl border border-black/[0.08] p-4">
              <summary class="cursor-pointer font-bold text-forest">Ajouter une réservation</summary>
<form id="reservation-form" class="mt-4 space-y-3" method="POST" action="">

    <!-- CLIENT -->
    <label class="block text-xs font-semibold text-ink/60">
        Client

        <select name="id_client" required
            class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm outline-none focus:border-forest">

            <option value="">Choose a client</option>

            <?php

            $stmt = $pdo->query(
                "SELECT id_client, nom, prenom FROM client"
            );

            while ($cli = $stmt->fetch(PDO::FETCH_ASSOC)):

            ?>

                <option value="<?= htmlspecialchars($cli['id_client']) ?>"
                    <?= ($id_client == $cli['id_client']) ? 'selected' : '' ?>>

                    <?= htmlspecialchars(
                        $cli['id_client'] . ' - ' .
                        $cli['nom'] . ' ' .
                        $cli['prenom']
                    ) ?>

                </option>

            <?php endwhile; ?>

        </select>
    </label>


    <!-- VEHICLE -->
    <label class="block text-xs font-semibold text-ink/60">
        Véhicule

        <select name="id_vehicule" required
            class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm outline-none focus:border-forest">

            <option value="">Choose a vehicle</option>

            <?php

            $stmt = $pdo->query(
                "SELECT id_vehicule, marque, immatriculation FROM vehicule"
            );

            while ($veh = $stmt->fetch(PDO::FETCH_ASSOC)):

            ?>

                <option value="<?= htmlspecialchars($veh['id_vehicule']) ?>"
                    <?= ($id_vehicule == $veh['id_vehicule']) ? 'selected' : '' ?>>

                    <?= htmlspecialchars(
                        $veh['id_vehicule'] . ' - ' .
                        $veh['marque'] . ' / ' .
                        $veh['immatriculation']
                    ) ?>

                </option>

            <?php endwhile; ?>

        </select>
    </label>


    <!-- DATES -->
    <div class="grid grid-cols-2 gap-3">

        <label class="block text-xs font-semibold text-ink/60">
            Début

            <input
                name="date_debut"
                type="date"
                required
                value="<?= htmlspecialchars($date_debut) ?>"
                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
            />

        </label>


        <label class="block text-xs font-semibold text-ink/60">
            Fin

            <input
                name="date_fin"
                type="date"
                required
                value="<?= htmlspecialchars($date_fin) ?>"
                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
            />

        </label>

    </div>


    <!-- PRICE AND DEPOSIT -->
    <div class="grid grid-cols-2 gap-3">

        <label class="block text-xs font-semibold text-ink/60">
            Prix / jour (DH)

            <input
                name="prix_jour"
                type="number"
                min="0.01"
                step="0.01"
                required
                value="<?= htmlspecialchars($prix_jour) ?>"
                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
            />

        </label>


        <label class="block text-xs font-semibold text-ink/60">
            Caution (DH)

            <input
                name="caution"
                type="number"
                min="0"
                step="0.01"
                value="<?= htmlspecialchars($caution) ?>"
                class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
            />

        </label>

    </div>


    <!-- STATUS -->
    <label class="block text-xs font-semibold text-ink/60">
        Statut

        <select name="statut"
            class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm outline-none focus:border-forest">

            <option value="Confirmee"
                <?= $statut == "Confirmee" ? 'selected' : '' ?>>
                Confirmée
            </option>

            <option value="en_attente"
                <?= $statut == "en_attente" ? 'selected' : '' ?>>
                En attente
            </option>

            <option value="annulee"
                <?= $statut == "annulee" ? 'selected' : '' ?>>
                Annulée
            </option>

        </select>
    </label>


    <!-- ERROR MESSAGE -->
    <?php if (!empty($errormessag)): ?>

        <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700">
            <?= htmlspecialchars($errormessag) ?>
        </div>

    <?php endif; ?>


    <!-- SUCCESS MESSAGE -->
    <?php if (!empty($succsesmessag)): ?>

        <div class="rounded-lg bg-green-100 p-3 text-sm text-green-700">
            <?= htmlspecialchars($succsesmessag) ?>
        </div>

    <?php endif; ?>


    <!-- SUBMIT BUTTON -->
    <button
        class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
        type="submit">

        Enregistrer la réservation

    </button>

</form>
            </details>

            <details class="rounded-xl border border-black/[0.08] p-4">
              <summary class="cursor-pointer font-bold text-forest">Ajouter un entretien</summary>
<form id="maintenance-form" class="mt-4 space-y-3" method="POST" action="">

    <label class="block text-xs font-semibold text-ink/60">
        Véhicule

        <select name="id_vehicule" required
            class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm outline-none focus:border-forest">

            <option value="">Choose a vehicle</option>

            <?php
            $stmt = $pdo->query(
                "SELECT id_vehicule, marque, immatriculation FROM vehicule"
            );

            while ($veh = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>

                <option value="<?= htmlspecialchars($veh['id_vehicule']) ?>"
                    <?= ($id_vehicule == $veh['id_vehicule']) ? 'selected' : '' ?>>

                    <?= htmlspecialchars(
                        $veh['id_vehicule'] . ' - ' .
                        $veh['marque'] . ' / ' .
                        $veh['immatriculation']
                    ) ?>

                </option>

            <?php endwhile; ?>

        </select>
    </label>

    <label class="block text-xs font-semibold text-ink/60">
        Date prévue

        <input
            name="date_entretien"
            type="date"
            required
            value="<?= htmlspecialchars($date_entretien) ?>"
            class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
        />
    </label>

    <label class="block text-xs font-semibold text-ink/60">
        Détail

        <input
            name="description"
            required
            value="<?= htmlspecialchars($description) ?>"
            class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
        />
    </label>

    <button
        class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
        type="submit">

        Enregistrer l’entretien

    </button>

</form>
            </details>

            <details class="rounded-xl border border-black/[0.08] p-4">
              <summary class="cursor-pointer font-bold text-forest">Ajouter un paiement</summary>
<form id="payment-form" class="mt-4 space-y-3" method="POST" action="">

    <label class="block text-xs font-semibold text-ink/60">
        Réservation

        <select name="id_reservation" required
            class="mt-1 w-full rounded-lg border border-black/10 bg-white px-3 py-2 text-sm outline-none focus:border-forest">

            <option value="">Choose a reservation</option>

            <?php
            $stmt = $pdo->query(
                "SELECT id_reservation, statut FROM reservation"
            );

            while ($res = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>

                <option value="<?= htmlspecialchars($res['id_reservation']) ?>"
                    <?= ($id_reservation == $res['id_reservation']) ? 'selected' : '' ?>>

                    <?= htmlspecialchars(
                        $res['id_reservation'] . ' - ' . $res['statut']
                    ) ?>

                </option>

            <?php endwhile; ?>

        </select>
    </label>

    <label class="block text-xs font-semibold text-ink/60">
        Date du paiement

        <input
            name="date_paiement"
            type="date"
            required
            value="<?= htmlspecialchars($date_paiement) ?>"
            class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
        />
    </label>

    <label class="block text-xs font-semibold text-ink/60">
        Montant (DH)

        <input
            name="montant"
            type="number"
            min="0.01"
            step="0.01"
            required
            value="<?= htmlspecialchars($montant) ?>"
            class="mt-1 w-full rounded-lg border border-black/10 px-3 py-2 text-sm outline-none focus:border-forest"
        />
    </label>

    <button
        class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-[#164735]"
        type="submit">
        Enregistrer le paiement
    </button>

</form>
            </details>
          </div>
        </section>