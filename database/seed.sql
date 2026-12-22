USE kari;

INSERT INTO client (nom, prenom, telephone, email)
VALUES
  ('El Amrani', 'Karim', '0612345601', 'karim.elamrani@exemple.ma'),
  ('Benali', 'Sara', '0623456702', 'sara.benali@exemple.ma'),
  ('Ouazzani', 'Mehdi', '0634567803', 'mehdi.ouazzani@exemple.ma'),
  ('Haddou', 'Nadia', '0645678904', 'nadia.haddou@exemple.ma'),
  ('Martin', 'Julien', '0656789005', 'julien.martin@exemple.fr'),
  ('Ait Brahim', 'Youssra', '0667890106', 'youssra.aitbrahim@exemple.ma'),
  ('Tahiri', 'Omar', '0678901207', 'omar.tahiri@exemple.ma'),
  ('Rahmouni', 'Imane', '0689012308', 'imane.rahmouni@exemple.ma'),
  ('Garcia', 'Lucia', '0690123409', 'lucia.garcia@exemple.es');

INSERT INTO vehicule (marque, modele, immatriculation, prix_jour)
VALUES
  ('Dacia', 'Logan', '48213-A-6', 25000),
  ('Renault', 'Clio 5', '51877-B-6', 30000),
  ('Peugeot', '208', '60342-A-6', 35000),
  ('Hyundai', 'Accent', '37129-D-6', 28000),
  ('Dacia', 'Duster', '55901-B-6', 45000),
  ('Toyota', 'Corolla Hybride', '62458-A-6', 60000);

INSERT INTO reservation
  (id_client, id_vehicule, date_debut, date_fin, prix_jour, caution, statut, ref)
VALUES
  ((SELECT id_client FROM client WHERE telephone = '0612345601'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '48213-A-6'), '2026-09-05', '2026-09-08', 25000, 200000, 'terminee', 'R001'),
  ((SELECT id_client FROM client WHERE telephone = '0656789005'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '62458-A-6'), '2026-09-10', '2026-09-20', 60000, 500000, 'terminee', 'R002'),
  ((SELECT id_client FROM client WHERE telephone = '0623456702'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '51877-B-6'), '2026-09-12', '2026-09-14', 30000, 150000, 'terminee', 'R003'),
  ((SELECT id_client FROM client WHERE telephone = '0678901207'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '55901-B-6'), '2026-09-18', '2026-09-25', 45000, 300000, 'terminee', 'R004'),
  ((SELECT id_client FROM client WHERE telephone = '0634567803'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '37129-D-6'), '2026-09-28', '2026-10-01', 28000, 0, 'terminee', 'R005'),
  ((SELECT id_client FROM client WHERE telephone = '0690123409'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '60342-A-6'), '2026-10-02', '2026-10-12', 35000, 250000, 'terminee', 'R006'),
  ((SELECT id_client FROM client WHERE telephone = '0612345601'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '51877-B-6'), '2026-10-10', '2026-10-12', 30000, 150000, 'terminee', 'R007'),
  ((SELECT id_client FROM client WHERE telephone = '0645678904'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '48213-A-6'), '2026-10-15', '2026-10-18', 25000, 200000, 'annulee', 'R008'),
  ((SELECT id_client FROM client WHERE telephone = '0678901207'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '62458-A-6'), '2026-10-20', '2026-10-23', 60000, 400000, 'terminee', 'R009'),
  ((SELECT id_client FROM client WHERE telephone = '0667890106'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '55901-B-6'), '2026-10-28', '2026-11-02', 45000, 300000, 'terminee', 'R010'),
  ((SELECT id_client FROM client WHERE telephone = '0689012308'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '60342-A-6'), '2026-11-05', '2026-11-07', 35000, 200000, 'terminee', 'R011'),
  ((SELECT id_client FROM client WHERE telephone = '0623456702'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '37129-D-6'), '2026-11-10', '2026-11-15', 28000, 150000, 'terminee', 'R012'),
  ((SELECT id_client FROM client WHERE telephone = '0678901207'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '48213-A-6'), '2026-11-14', '2026-11-16', 25000, 200000, 'terminee', 'R013'),
  ((SELECT id_client FROM client WHERE telephone = '0612345601'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '62458-A-6'), '2026-11-20', '2026-11-24', 60000, 400000, 'terminee', 'R014'),
  ((SELECT id_client FROM client WHERE telephone = '0656789005'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '55901-B-6'), '2026-12-01', '2026-12-05', 45000, 300000, 'annulee', 'R015'),
  ((SELECT id_client FROM client WHERE telephone = '0634567803'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '60342-A-6'), '2026-12-10', '2026-12-18', 35000, 200000, 'en_cours', 'R016'),
  ((SELECT id_client FROM client WHERE telephone = '0645678904'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '48213-A-6'), '2026-12-12', '2026-12-20', 25000, 200000, 'en_cours', 'R017'),
  ((SELECT id_client FROM client WHERE telephone = '0667890106'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '51877-B-6'), '2026-12-19', '2026-12-22', 30000, 150000, 'confirmee', 'R018'),
  ((SELECT id_client FROM client WHERE telephone = '0690123409'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '62458-A-6'), '2026-12-23', '2027-01-03', 60000, 500000, 'confirmee', 'R019'),
  ((SELECT id_client FROM client WHERE telephone = '0689012308'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '37129-D-6'), '2026-12-26', '2026-12-28', 28000, 150000, 'en_attente', 'R020'),
  ((SELECT id_client FROM client WHERE telephone = '0678901207'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '55901-B-6'), '2027-01-05', '2027-01-09', 45000, 300000, 'en_attente', 'R021'),
  ((SELECT id_client FROM client WHERE telephone = '0623456702'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '48213-A-6'), '2027-01-15', '2027-01-17', 25000, 200000, 'confirmee', 'R022'),
  ((SELECT id_client FROM client WHERE telephone = '0612345601'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '62458-A-6'), '2026-11-20', '2026-11-24', 60000, 400000, 'terminee', 'R023'),
  ((SELECT id_client FROM client WHERE telephone = '0667890106'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '60342-A-6'), '2026-12-15', '2026-12-17', 35000, 200000, 'confirmee', 'R024'),
  ((SELECT id_client FROM client WHERE telephone = '0689012308'), (SELECT id_vehicule FROM vehicule WHERE immatriculation = '51877-B-6'), '12/11/2026', '2026-11-09', 30000, 150000, 'annulee', 'R025');


INSERT INTO paiement (id_reservation, montant, date_paiement)
VALUES
  ((SELECT id_reservation FROM reservation WHERE ref = 'R001'),  75000, '2026-09-08'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R002'), 300000, '2026-09-10'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R002'), 300000, '2026-09-20'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R003'),  60000, '2026-09-14'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R004'), 315000, '2026-09-25'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R005'),  84000, '2026-10-01'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R006'), 350000, '2026-10-12'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R007'),  60000, '2026-10-12'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R009'), 180000, '2026-10-23'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R010'), 225000, '2026-11-02'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R011'),  70000, '2026-11-07'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R012'), 100000, '2026-11-15'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R013'),  50000, '2026-11-16'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R014'), 240000, '2026-11-24'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R016'), 140000, '2026-12-10'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R017'), 100000, '2026-12-12'),
  ((SELECT id_reservation FROM reservation WHERE ref = 'R019'), 200000, '2026-12-01');

INSERT INTO entretien (id_vehicule, date_entretien, description)
VALUES
  ((SELECT id_vehicule FROM vehicule WHERE immatriculation = '48213-A-6'), '2026-09-20', 'vidange — 46000 km'),
  ((SELECT id_vehicule FROM vehicule WHERE immatriculation = '37129-D-6'), '2026-10-05', 'pneus — Michelin x4'),
  ((SELECT id_vehicule FROM vehicule WHERE immatriculation = '62458-A-6'), '2026-10-28', 'revision'),
  ((SELECT id_vehicule FROM vehicule WHERE immatriculation = '55901-B-6'), '2026-11-05', 'freins — plaquettes AV'),
  ((SELECT id_vehicule FROM vehicule WHERE immatriculation = '51877-B-6'), '2026-11-18', 'vidange'),
  ((SELECT id_vehicule FROM vehicule WHERE immatriculation = '60342-A-6'), '2026-12-28', 'controle technique — prévu le 2026-12-28'),
  ((SELECT id_vehicule FROM vehicule WHERE immatriculation = '37129-D-6'), '2027-01-08', 'courroie distribution — prévu le 2027-01-08 — urgent avant 80000 km'),
  ((SELECT id_vehicule FROM vehicule WHERE immatriculation = '48213-A-6'), '2027-01-02', 'vidange — prévue le 2027-01-02'),
  ((SELECT id_vehicule FROM vehicule WHERE immatriculation = '62458-A-6'), '2027-03-15', 'revision — prévue le 2027-03-15');INSERT INTO kari.client (nom, prenom, telephone, email)
