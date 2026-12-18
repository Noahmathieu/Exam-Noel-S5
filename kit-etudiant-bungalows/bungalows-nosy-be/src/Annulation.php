<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    public static function calculer(int $net,int $verse,string $arrivee,string $dateAnnulation): array {
        $joursAvantArrivee = Dates::ecartJours($dateAnnulation, $arrivee);

        $saisonArrivee = Bungalow::saisonPrix($arrivee);
        $hauteSaison = $saisonArrivee !== false && (int) $saisonArrivee['pourcentage'] === 150;

        if ($hauteSaison) {
            if ($joursAvantArrivee >= 28) {
                $pourcentage = 0;
            } elseif ($joursAvantArrivee >= 14) {
                $pourcentage = 30;
            } elseif ($joursAvantArrivee >= 4) {
                $pourcentage = 70;
            } else {
                $pourcentage = 100;
            }
        } else {
            if ($joursAvantArrivee >= 14) {
                $pourcentage = 0;
            } elseif ($joursAvantArrivee >= 7) {
                $pourcentage = 30;
            } elseif ($joursAvantArrivee >= 2) {
                $pourcentage = 70;
            } else {
                $pourcentage = 100;
            }
        }

        $penalite = intdiv($net * $pourcentage + 50, 100);

        return [
            'jours_avant_arrivee' => $joursAvantArrivee,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}