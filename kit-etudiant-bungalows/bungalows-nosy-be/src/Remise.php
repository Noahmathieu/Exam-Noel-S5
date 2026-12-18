<?php

declare(strict_types=1);

namespace Bungalows;

final class Remise
{
    public static function appliquerRemiseLongueDuree(int $sousTotal, int $nbNuits): int
    {
        return self::calculerRemise('longue_duree', $sousTotal, self::pourcentageLongueDuree($nbNuits))['net'];
    }

    public static function appliquerRemiseFidelite(
        int $sousTotal,
        int $sejoursTermines,
        array $nuits
    ): int {
        return self::calculerRemise('fidelite', $sousTotal, self::pourcentageFidelite($sejoursTermines, $nuits))['net'];
    }


    public static function recupererRemises(
        int $sousTotal,
        int $nbNuits,
        int $sejoursTermines,
        array $nuits
    ): array {
        return [
            'longue_duree' => self::calculerRemise('longue_duree', $sousTotal, self::pourcentageLongueDuree($nbNuits)),
            'fidelite' => self::calculerRemise('fidelite', $sousTotal, self::pourcentageFidelite($sejoursTermines, $nuits)),
        ];
    }


    public static function comparerRemises(
        int $sousTotal,
        int $nbNuits,
        int $sejoursTermines,
        array $nuits
    ): array {
        $remises = self::recupererRemises($sousTotal, $nbNuits, $sejoursTermines, $nuits);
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
        array $nuits
    ): int {
        return self::comparerRemises($sousTotal, $nbNuits, $sejoursTermines, $nuits)['net'];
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

    private static function pourcentageFidelite(int $sejoursTermines, array $nuits): int
    {
        foreach ($nuits as $nuit) {
            if (Tarif::coefficientSaisonNuit($nuit) === 150) {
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

        $remise = (int) round(($sousTotal * $pct) / 100, 0, PHP_ROUND_HALF_UP);

        return [
            'source' => $source,
            'pct' => $pct,
            'remise' => $remise,
            'net' => max(0, $sousTotal - $remise),
        ];
    }
}