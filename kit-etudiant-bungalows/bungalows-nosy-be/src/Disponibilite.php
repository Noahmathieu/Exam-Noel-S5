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
        $sql = 'SELECT 
        (SELECT COUNT(*) FROM reservation WHERE id_bungalow = :id 
        AND statut = \'CONFIRMEE\' 
        AND arrivee < :depart AND depart > :arrivee 
        AND (:ignore_id IS NULL OR id != :ignore_id)) + (SELECT COUNT(*) FROM fermeture WHERE id_bungalow = :id AND debut < :depart AND fin > :arrivee)';

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $bungalowId, PDO::PARAM_INT);
        $stmt->bindValue(':arrivee', $arrivee, PDO::PARAM_STR);
        $stmt->bindValue(':depart', $depart, PDO::PARAM_STR);
        $stmt->bindValue(':ignore_id', $ignorerReservationId, $ignorerReservationId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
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