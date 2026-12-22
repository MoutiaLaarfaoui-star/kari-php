<?php 
require_once __DIR__ . '/config/db.php';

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
