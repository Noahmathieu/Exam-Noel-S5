<?php
declare(strict_types=1);

namespace Bungalows;

final class Remise
{
  public static function appliquerRemiseLongueDuree(int $sousTotal, int $nbNuits): int
    {
        if ($sousTotal <= 0) {
            return 0;
        }

        if ($nbNuits >= 14) {
            $pct = 15;
        } elseif ($nbNuits >= 7) {
            $pct = 10;
        } else {
            return $sousTotal;
        }

        $remise = (int) round(($sousTotal * $pct) / 100, 0, PHP_ROUND_HALF_UP);

        return max(0, $sousTotal - $remise);
    }
}