# Notes du binôme

**Binôme :** ANDRIANANTENAINA Noah et HERINIAINA Fiorenantsoa Mitia
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 |Validation de la demande (R1, R3, R4) |Disponibilité (R2) |
| 2 |Saisons, week-end, séjour minimal (R5 à R7) |	Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14)|Réservation sûre (R9, R15) |

## Architecture choisie

`Dates` gère les dates et les nuits ; `Disponibilite` compte en SQL les séjours et fermetures qui se chevauchent ; `Bungalow` lit les capacités et saisons ; `Tarif` calcule le prix de chaque nuit ; `Remise`, `Fidelite`, `TaxeSejour`, `Acompte` et `Annulation` portent les autres règles ; `Base` ouvre et synchronise SQLite sans supprimer les réservations existantes. Les routes transmettent les résultats à `accueil.php`.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour d'un départ (Ylang, 16–18 janvier) | Les bornes sont semi-ouvertes : le départ n'est pas une nuit occupée | Vérifié sur SQLite mémoire : disponible |
| 2 | R2 | Une nuit commune (Ylang, 13–15 janvier) | Une seule nuit commune suffit à refuser | Vérifié sur SQLite mémoire : indisponible |
| 3 | R2 | Fermeture Vanille du 1er au 8 mars | Même règle de chevauchement qu'une réservation | Vérifié : 2–4 mars bloqué |
| 4 | R2 | Départ au début de fermeture / arrivée à la réouverture | Départ le 1er mars et arrivée le 8 mars autorisés | Vérifié : 27 fév.–1er mars et 8–10 mars disponibles |
| 5 | R3 | 1 enfant, bungalow Ylang de 2 places | Les enfants occupent une demi-place chacun, arrondie au supérieur | Vérifié par POST `/devis` : refus capacité |
| 6 | R12 | Arrivée dans moins de 7 jours (cas G) | Acompte égal au net | Vérifié sur le devis G : 2 340 000 Ar |
| 7 | R15 | Deux demandes simultanées pour les mêmes dates | La seconde revérifie après le commit de la première | Vérifié par `concurrence.php` sur SQLite temporaire |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14+ | 0 % | 0 % à partir de 28 jours |
| 7–13 | 30 % | 30 % à partir de 14 jours |
| 2–6 | 70 % | 70 % à partir de 4 jours |
| 0–1 ou arrivée dépassée | 100 % | 100 % de 0 à 3 jours ou arrivée dépassée |

## Réponses aux questions

1. Le chevauchement existe si `arrivéeDemandée < départExistante` **et** `départDemandé > arrivéeExistante`. Les égalités aux bornes ne créent pas de nuit commune.
2. Un départ le matin et une nouvelle arrivée le même jour sont possibles : le personnel prépare le bungalow entre les deux séjours.
3. « Non cumulable » signifie que les deux remises sont possibles mais seule la plus forte est appliquée. « Non applicable » signifie qu'aucune remise fidélité n'est éligible si le séjour touche la haute saison.
4. La taxe est limitée aux sept premières nuits : 2 000 Ar × 2 adultes × 7 nuits = 28 000 Ar.
5. La nuit d'arrivée détermine la haute saison et double les seuils : à 13 jours d'une arrivée moyenne la pénalité est 30 %, contre 70 % pour une arrivée haute saison (seuil haute saison de 14 jours).
6. `DELETE` ferait perdre l'historique de la réservation et les montants versés/calculés, ainsi que la date et le motif financier de l'annulation.
7. Sans verrou, A vérifie libre, B vérifie libre, puis A et B insèrent : double réservation. `BEGIN IMMEDIATE` prend le verrou d'écriture avant la vérification ; B attend le verrou (jusqu'au délai SQLite configuré), puis revérifie et constate que A a réservé.

## Bogue le plus instructif

Le message de disponibilité pouvait masquer un refus de capacité, et le devis n'était pas transmis sous la forme attendue par la vue. La cause était le raccordement incomplet entre la route et `accueil.php`. Les refus et le retour R2 sont maintenant affichés, puis le devis accepté montre les montants et le détail nuit par nuit. Vérification par requêtes HTTP.
