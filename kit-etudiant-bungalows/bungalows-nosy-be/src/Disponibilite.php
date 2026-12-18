<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public function __construct(private readonly PDO $pdo) {}

    public function compterConflits(
        int $bungalowId,
        string $arrivee,
        string $depart,
        ?int $ignorerReservationId = null
    ): int {
       $sql = 'SELECT (SELECT COUNT(*) FROM reservation WHERE id_bungalow = :id_res AND statut = \'CONFIRMEE\' AND arrivee < :depart_res AND depart > :arrivee_res AND (:ignore_id IS NULL OR id != :ignore_id)) + (SELECT COUNT(*) FROM fermeture WHERE id_bungalow = :id_ferm AND debut < :depart_ferm AND fin > :arrivee_ferm)';

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id_res', $bungalowId, PDO::PARAM_INT);
        $stmt->bindValue(':arrivee_res', $arrivee, PDO::PARAM_STR);
        $stmt->bindValue(':depart_res', $depart, PDO::PARAM_STR);
        $stmt->bindValue(':ignore_id', $ignorerReservationId, $ignorerReservationId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':id_ferm', $bungalowId, PDO::PARAM_INT);
        $stmt->bindValue(':arrivee_ferm', $arrivee, PDO::PARAM_STR);
        $stmt->bindValue(':depart_ferm', $depart, PDO::PARAM_STR);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function estDisponible(
        int $bungalowId,
        string $arrivee,
        string $depart,
        ?int $ignorerReservationId = null
    ): bool {
        return $this->compterConflits($bungalowId, $arrivee, $depart, $ignorerReservationId) === 0;
    }
}