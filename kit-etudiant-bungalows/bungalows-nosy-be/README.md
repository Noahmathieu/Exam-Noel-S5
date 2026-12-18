# Bungalows de Nosy Be

Application de réservation Flight PHP/SQLite couvrant les niveaux 1 à 3 du TP : validation et disponibilité, devis détaillé, réservation transactionnelle et annulation.

## Démarrage

```bash
composer install
php -S localhost:8000 -t public    # puis ouvrir http://localhost:8000
```

La base SQLite `data/bungalows.sqlite` est créée au premier appel à partir de `schema.sql` et `seed.sql`. Si elle existe déjà, l'application ajoute les tables et périodes saisonnières manquantes sans supprimer les réservations.

Pour repartir sur les données de démonstration, sauvegarder puis supprimer `data/bungalows.sqlite` avant de relancer l'application.

## Contenu

| Fichier | Rôle |
|---|---|
| `public/index.php` | Routes `GET /`, `POST /devis`, `POST /reserver` et `POST /annuler/@id` |
| `app/views/accueil.php` | Formulaire, devis, messages de retour et liste des réservations |
| `src/Base.php` | Connexion et synchronisation additive de SQLite |
| `src/Dates.php` | Validation et calcul des dates/nuits |
| `src/Disponibilite.php` | Contrôle SQL des réservations et fermetures |
| `src/Tarif.php`, `src/Remise.php`, `src/Fidelite.php` | Calcul du devis et des remises |
| `src/TaxeSejour.php`, `src/Acompte.php` | Taxe et acompte |
| `src/Annulation.php` | Pénalité d'annulation |
| `concurrence.php` | Démonstration de la protection `BEGIN IMMEDIATE` |
| `schema.sql`, `seed.sql` | Tables et données de démonstration |
| `NOTES.md` | Répartition, cas limites, décision d'annulation et réponses aux questions |
| `journal/` | Journaux individuels de bord et d'usage de l'IA |

## Dépôt public

Le projet est hébergé sur un dépôt public (GitHub ou GitLab.com), un par binôme. Le dossier `journal/` y est envoyé avec le code, un journal par personne : poussez après chaque commit (`git push`), étiquettes comprises (`git push --tags`). La marche à suivre est dans `tp-etudiant.md`, section 1.3.
