<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remise
{
    public static function appliquerRemiseLongueDuree(int $sousTotal, int $nbNuits): int
    {
        return self::calculerRemise('longue_duree', $sousTotal, self::pourcentageLongueDuree($nbNuits))['net'];
    }

    public static function appliquerRemiseFidelite(
        int $sousTotal,
        int $sejoursTermines,
        array $nuits,
        ?PDO $db = null
    ): int {
        return self::calculerRemise('fidelite', $sousTotal, self::pourcentageFidelite($sejoursTermines, $nuits, $db))['net'];
    }


    public static function recupererRemises(
        int $sousTotal,
        int $nbNuits,
        int $sejoursTermines,
        array $nuits,
        ?PDO $db = null
    ): array {
        return [
            'longue_duree' => self::calculerRemise('longue_duree', $sousTotal, self::pourcentageLongueDuree($nbNuits)),
            'fidelite' => self::calculerRemise('fidelite', $sousTotal, self::pourcentageFidelite($sejoursTermines, $nuits, $db)),
        ];
    }


    public static function comparerRemises(
        int $sousTotal,
        int $nbNuits,
        int $sejoursTermines,
        array $nuits,
        ?PDO $db = null
    ): array {
        $remises = self::recupererRemises($sousTotal, $nbNuits, $sejoursTermines, $nuits, $db);
        $longueDuree = $remises['longue_duree'];
        $fidelite = $remises['fidelite'];

        if ($longueDuree['pct'] === 0 && $fidelite['pct'] === 0) {
            return [
                'source' => 'aucune',
                'pct' => 0,
                'remise' => 0,
                'net' => max(0, $sousTotal),
            ];
        }

        return $longueDuree['pct'] >= $fidelite['pct'] ? $longueDuree : $fidelite;
    }

    public static function appliquerRemise(
        int $sousTotal,
        int $nbNuits,
        int $sejoursTermines,
        array $nuits,
        ?PDO $db = null
    ): int {
        return self::comparerRemises($sousTotal, $nbNuits, $sejoursTermines, $nuits, $db)['net'];
    }

    private static function pourcentageLongueDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7) {
            return 10;
        }

        return 0;
    }

    private static function pourcentageFidelite(int $sejoursTermines, array $nuits, ?PDO $db = null): int
    {
        foreach ($nuits as $nuit) {
            if (Tarif::coefficientSaisonNuit($nuit, $db) === 150) {
                return 0;
            }
        }

        if ($sejoursTermines >= 5) {
            return 8;
        }
        if ($sejoursTermines >= 2) {
            return 5;
        }

        return 0;
    }

    private static function calculerRemise(string $source, int $sousTotal, int $pct): array
    {
        if ($sousTotal <= 0 || $pct <= 0) {
            return [
                'source' => $source,
                'pct' => 0,
                'remise' => 0,
                'net' => max(0, $sousTotal),
            ];
        }

        $remise = intdiv($sousTotal * $pct + 50, 100);

        return [
            'source' => $source,
            'pct' => $pct,
            'remise' => $remise,
            'net' => max(0, $sousTotal - $remise),
        ];
    }
}
