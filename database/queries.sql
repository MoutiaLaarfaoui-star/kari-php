-- 1) véhicules disponibles aujourd'hui

SELECT v.*
FROM vehicule v
WHERE NOT EXISTS (
    SELECT 1
    FROM reservation r
    WHERE r.id_vehicule = v.id_vehicule
      AND r.statut IN ('confirmee', 'en_cours')
      AND CURDATE() BETWEEN r.date_debut AND r.date_fin
);

-- 2) réservations d'un client avec modèle et immatriculation

SELECT
    c.nom,
    c.prenom,
    v.marque,
    v.modele,
    v.immatriculation,
    r.date_debut,
    r.date_fin
FROM reservation r

INNER JOIN client c
    ON r.id_client = c.id_client

INNER JOIN vehicule v
    ON r.id_vehicule = v.id_vehicule

WHERE c.id_client = 1;

-- 3) chiffre d'affaires par mois

SELECT
    DATE_FORMAT(date_paiement, '%Y-%m') AS mois,
    SUM(montant) AS chiffre_affaires
FROM paiement
GROUP BY DATE_FORMAT(date_paiement, '%Y-%m')
ORDER BY mois;

-- 4) clients sans réservation avec LEFT JOIN

SELECT
    c.id_client,
    c.nom,
    c.prenom
FROM client c

LEFT JOIN reservation r
    ON c.id_client = r.id_client

WHERE r.id_reservation IS NULL;

-- 5) véhicules dont le prix_jour dépasse la moyenne

SELECT
    marque,
    modele,
    prix_jour
FROM vehicule
WHERE prix_jour > (
    SELECT AVG(prix_jour)
    FROM vehicule
);

-- 6) réservations par statut avec GROUP BY 

SELECT statut, COUNT(id_reservation) AS total_reservations
FROM reservation
GROUP BY statut;

-- 7) clients ayant plus de 2 réservations avec HAVING

SELECT id_client, COUNT(id_reservation) AS total_reservations
FROM reservation
GROUP BY id_client
HAVING COUNT(id_reservation) > 2;

-- 8)  total encaissé par véhicule

SELECT
    v.id_vehicule,
    v.marque,
    v.modele,
    SUM(p.montant) AS total_encaisse
FROM vehicule v
INNER JOIN reservation r
    ON v.id_vehicule = r.id_vehicule
INNER JOIN paiement p
    ON r.id_reservation = p.id_reservation
GROUP BY
    v.id_vehicule,
    v.marque,
    v.modele
ORDER BY total_encaisse DESC;

--  9) entretiens prévus dans 30 jours

SELECT *
FROM entretien
WHERE date_entretien BETWEEN CURDATE()
AND DATE_ADD(CURDATE(), INTERVAL 30 DAY);

-- 10) top 3 des véhicules les plus loués avec LIMIT. Chaque requête répond à une question métier écrite en commentaire.

SELECT
    v.id_vehicule,
    v.marque,
    v.modele,
    COUNT(r.id_reservation) AS total_locations
FROM vehicule v
INNER JOIN reservation r
    ON v.id_vehicule = r.id_vehicule
GROUP BY
    v.id_vehicule,
    v.marque,
    v.modele
ORDER BY total_locations DESC
LIMIT 3;