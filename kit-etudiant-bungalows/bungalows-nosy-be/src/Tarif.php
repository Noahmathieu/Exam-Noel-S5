<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use RuntimeException;

/** Calcul des prix unitaires en ariary, à partir de la saison de chaque nuit. */
final class Tarif
{
    public static function coefficientSaisonNuit(string $nuit, ?PDO $db = null): int
    {
        $saison = Bungalow::saisonPrix($nuit, $db);
        if ($saison === false) {
            throw new RuntimeException("Aucune saison définie pour la nuit du {$nuit}.");
        }

        return (int) $saison['pourcentage'];
    }

    public static function calculerPrixNuit(int $prixBase, string $nuit, ?PDO $db = null): int
    {
        $saison = self::coefficientSaisonNuit($nuit, $db);
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new RuntimeException("Date de nuit invalide : {$nuit}.");
        }
        $weekend = in_array((int) $date->format('N'), [5, 6], true) ? 120 : 100;

        return intdiv($prixBase * $saison * $weekend + 5000, 10000);
    }

    /** Calcule le sous-total des nuits pour le bungalow demandé. */
    public static function calculerSousTotal(PDO $pdo, int $bungalowId, array $nuits): int
    {
        $bungalow = Bungalow::getByid($bungalowId, $pdo);
        if ($bungalow === false) {
            throw new RuntimeException('Numéro de bungalow inexistant.');
        }

        $total = 0;
        foreach ($nuits as $nuit) {
            $total += self::calculerPrixNuit((int) $bungalow['prix_base'], (string) $nuit, $pdo);
        }
        return $total;
    }
}
