<?php

declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class Acompte
{
    public const TAUX_POURCENT = 30;
    public const DELAI_JOURS_NET_ENTIER = 7;
    public const PAS_ARRONDI = 1000;

    public static function calculer(int $net, string $dateArrivee, string $dateJour): int
    {
        if ($net <= 0) {
            return 0;
        }

        $joursAvantArrivee = self::ecartJours($dateJour, $dateArrivee);
        if ($joursAvantArrivee < self::DELAI_JOURS_NET_ENTIER) {
            return $net;
        }

        $brut = ($net * self::TAUX_POURCENT) / 100;
        $arrondi = (int) (ceil($brut / self::PAS_ARRONDI) * self::PAS_ARRONDI);

        return min($arrondi, $net);
    }

    private static function ecartJours(string $debut, string $fin): int
    {
        $d1 = new DateTimeImmutable($debut);
        $d2 = new DateTimeImmutable($fin);

        return (int) $d1->diff($d2)->format('%r%a');
    }
}