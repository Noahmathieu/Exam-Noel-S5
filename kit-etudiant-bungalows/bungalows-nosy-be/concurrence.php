<?php
declare(strict_types=1);

/** Démonstration reproductible de la course et de sa protection SQLite. */
$fichier = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($fichier === false) {
    throw new RuntimeException('Impossible de créer la base temporaire.');
}

function connexion(string $fichier): PDO
{
    $pdo = new PDO('sqlite:' . $fichier);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA busy_timeout = 0');
    return $pdo;
}

function libre(PDO $pdo, int $bungalow, string $arrivee, string $depart): bool
{
    $sql = 'SELECT
        (SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = :id AND statut = \'CONFIRMEE\'
           AND arrivee < :depart AND depart > :arrivee)
        + (SELECT COUNT(*) FROM fermeture
           WHERE id_bungalow = :id AND debut < :depart AND fin > :arrivee)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $bungalow, ':arrivee' => $arrivee, ':depart' => $depart]);
    return (int) $stmt->fetchColumn() === 0;
}

function inserer(PDO $pdo, string $arrivee, string $depart, string $email): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO reservation
         (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
          statut, net, taxe, verse, cree_le)
         VALUES (1, :nom, :email, :arrivee, :depart, 1, 0,
                 \'CONFIRMEE\', 100000, 2000, 30000, \'2027-01-01\')'
    );
    $stmt->execute([
        ':nom' => $email,
        ':email' => $email . '@exemple.mg',
        ':arrivee' => $arrivee,
        ':depart' => $depart,
    ]);
}

try {
    $a = connexion($fichier);
    $a->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $a->exec(file_get_contents(__DIR__ . '/seed.sql'));
    $b = connexion($fichier);

    $arrivee = '2028-01-10';
    $depart = '2028-01-12';
    $aLibre = libre($a, 1, $arrivee, $depart);
    $bLibre = libre($b, 1, $arrivee, $depart);
    echo "Sans verrou : A voit libre=" . ($aLibre ? 'oui' : 'non')
        . ', B voit libre=' . ($bLibre ? 'oui' : 'non') . PHP_EOL;
    inserer($a, $arrivee, $depart, 'client-a');
    inserer($b, $arrivee, $depart, 'client-b');
    echo 'Sans verrou : deux insertions acceptées, conflits=' . (int) $a->query(
        "SELECT COUNT(*) FROM reservation WHERE id_bungalow = 1 AND arrivee = '{$arrivee}'"
    )->fetchColumn() . PHP_EOL;

    unset($a, $b);
    unlink($fichier);
    $a = connexion($fichier);
    $a->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $a->exec(file_get_contents(__DIR__ . '/seed.sql'));
    $b = connexion($fichier);
    $arrivee = '2028-02-10';
    $depart = '2028-02-12';

    $a->exec('BEGIN IMMEDIATE');
    echo 'Avec BEGIN IMMEDIATE : A vérifie et obtient le verrou : '
        . (libre($a, 1, $arrivee, $depart) ? 'libre' : 'occupé') . PHP_EOL;
    try {
        $b->exec('BEGIN IMMEDIATE');
        echo "Erreur : B a obtenu le verrou pendant la transaction de A." . PHP_EOL;
        $b->exec('ROLLBACK');
    } catch (PDOException $e) {
        echo 'Avec BEGIN IMMEDIATE : B ne peut pas vérifier/insérer pendant le verrou de A.' . PHP_EOL;
    }
    inserer($a, $arrivee, $depart, 'client-c');
    $a->exec('COMMIT');

    $b->exec('BEGIN IMMEDIATE');
    $bLibre = libre($b, 1, $arrivee, $depart);
    echo 'Après le commit de A, B vérifie : ' . ($bLibre ? 'libre' : 'occupé, seconde réservation refusée') . PHP_EOL;
    $b->exec('ROLLBACK');
} finally {
    if (isset($a) && $a instanceof PDO) {
        unset($a);
    }
    if (isset($b) && $b instanceof PDO) {
        unset($b);
    }
    if (is_file($fichier)) {
        unlink($fichier);
    }
}
