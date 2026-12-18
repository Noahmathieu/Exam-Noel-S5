<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Fidelite
{
    public static function compterSejoursTermines(PDO $db, string $email, string $dateJour): int
    {
        $emailNormalise = mb_strtolower(trim($email));
        if ($emailNormalise === '') {
            return 0;
        }

        $sql = 'SELECT COUNT(*) FROM reservation WHERE statut = \'CONFIRMEE\' AND LOWER(TRIM(email)) = :email AND depart <= :date_jour';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':email' => $emailNormalise,
            ':date_jour' => $dateJour,
        ]);

        return (int) $stmt->fetchColumn();
    }
}