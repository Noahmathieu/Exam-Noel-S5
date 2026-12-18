<?php

declare(strict_types=1);

namespace Bungalows;

final class TaxeSejour
{
    public const TARIF_ADULTE_NUIT = 2000;
    public const NUITS_MAX = 7;

    public static function calculer(int $nbNuits, int $adultes): int
    {
        if ($nbNuits <= 0 || $adultes <= 0) {
            return 0;
        }

        $nuitsFacturees = min($nbNuits, self::NUITS_MAX);

        return (int) round(
            self::TARIF_ADULTE_NUIT * $adultes * $nuitsFacturees,
            0,
            PHP_ROUND_HALF_UP
        );
    }
}