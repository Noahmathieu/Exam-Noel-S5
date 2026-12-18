<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Connexion SQLite fournie aux étudiants. */
final class Base
{
    private const RACINE = __DIR__ . '/..';

    /** Base de l'application (fichier data/bungalows.sqlite), créée avec les données de démonstration au premier appel. */
    public static function ouvrir(): PDO
    {
        $chemin = self::RACINE . '/data/bungalows.sqlite';
        $nouvelle = !file_exists($chemin);
        $db = self::connexion('sqlite:' . $chemin);
        if ($nouvelle) {
            $db->exec(file_get_contents(self::RACINE . '/schema.sql'));
            $db->exec(file_get_contents(self::RACINE . '/seed.sql'));
        } else {
            self::synchroniser($db);
        }
        return $db;
    }

    /** Base vide en mémoire, avec le schéma seulement : sert aux tests. */
    public static function enMemoire(): PDO
    {
        $db = self::connexion('sqlite::memory:');
        $db->exec(file_get_contents(self::RACINE . '/schema.sql'));
        return $db;
    }

    /** Ajoute les tables et paramètres saisonniers manquants sans toucher aux réservations existantes. */
    private static function synchroniser(PDO $db): void
    {
        $db->exec(<<<'SQL'
            CREATE TABLE IF NOT EXISTS saison (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                libelle TEXT NOT NULL,
                pourcentage NUMERIC NOT NULL
            );
            CREATE TABLE IF NOT EXISTS periode_saison (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                id_saison INTEGER NOT NULL,
                date_commence TEXT NOT NULL,
                date_fin TEXT NOT NULL,
                FOREIGN KEY (id_saison) REFERENCES saison(id)
            );
            CREATE INDEX IF NOT EXISTS idx_reservation_bungalow
                ON reservation(id_bungalow, arrivee, depart);
        SQL);

        $saisons = [
            ['Basse saison', 100],
            ['Moyenne saison', 120],
            ['Haute saison', 150],
        ];
        $insertSaison = $db->prepare(
            'INSERT INTO saison (libelle, pourcentage)
             SELECT :libelle, :pourcentage
             WHERE NOT EXISTS (SELECT 1 FROM saison WHERE pourcentage = :pourcentage)'
        );
        foreach ($saisons as [$libelle, $pourcentage]) {
            $insertSaison->execute([':libelle' => $libelle, ':pourcentage' => $pourcentage]);
        }

        $idSaison = [];
        foreach ($db->query('SELECT id, pourcentage FROM saison') as $ligne) {
            $idSaison[(int) $ligne['pourcentage']] = (int) $ligne['id'];
        }
        $periodes = [
            [100, '01-06', '04-30'], [120, '05-01', '07-14'],
            [150, '07-15', '09-15'], [120, '09-16', '11-30'],
            [100, '12-01', '12-14'], [150, '12-15', '01-05'],
        ];
        $insertPeriode = $db->prepare(
            'INSERT INTO periode_saison (id_saison, date_commence, date_fin)
             SELECT :id_saison, :debut, :fin
             WHERE NOT EXISTS (
                 SELECT 1 FROM periode_saison
                 WHERE id_saison = :id_saison AND date_commence = :debut AND date_fin = :fin
             )'
        );
        foreach ($periodes as [$pourcentage, $debut, $fin]) {
            $insertPeriode->execute([
                ':id_saison' => $idSaison[$pourcentage],
                ':debut' => $debut,
                ':fin' => $fin,
            ]);
        }
    }

    private static function connexion(string $dsn): PDO
    {
        $db = new PDO($dsn);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec('PRAGMA foreign_keys = ON');
        $db->exec('PRAGMA busy_timeout = 5000');
        return $db;
    }
}
