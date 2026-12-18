<?php

namespace Bungalows;

use PDO;

class Bungalow
{

    public static function getByid(int $id, ?PDO $db = null): array|false
    {
        $db ??= Base::ouvrir();
        $query = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $query->execute([':id' => $id]);
        return $query->fetch();
    }
    public static function checkCapacity(int $id, ?PDO $db = null): array|false
    {
        $db ??= Base::ouvrir();
        $query = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $query->execute([':id' => $id]);
        return $query->fetch();
    }
public static function saisonPrix(string $dateEntree, ?PDO $db = null): array|false
{
    $db ??= Base::ouvrir();
    $jourMois = substr($dateEntree, 5);
    $sql = "SELECT s.libelle AS saison, s.pourcentage
            FROM periode_saison ps
            JOIN saison s ON s.id = ps.id_saison
            WHERE
                (ps.date_commence <= ps.date_fin
                    AND :jour1 BETWEEN ps.date_commence AND ps.date_fin)
                OR
                (ps.date_commence > ps.date_fin
                    AND (:jour2 >= ps.date_commence OR :jour3 <= ps.date_fin))";

    $requete = $db->prepare($sql);
    $requete->execute([
        ':jour1' => $jourMois,
        ':jour2' => $jourMois,
        ':jour3' => $jourMois,
    ]);

    return $requete->fetch();
}

}
