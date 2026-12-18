<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Acompte;
use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Bungalow;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\Fidelite;
use Bungalows\Remise;
use Bungalows\TaxeSejour;
use Bungalows\Tarif;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/** Affiche l'accueil en lui transmettant les données courantes et le résultat de la route. */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query(
            'SELECT r.*, b.nom AS bungalow FROM reservation r
             JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id'
        )->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Conserve les champs saisis pour réaffichage après validation ou refus. */
function lireSaisie(object $donnees): array
{
    return [
        'id_bungalow' => (int) ($donnees->id_bungalow ?? 0),
        'nom_client' => trim((string) ($donnees->nom_client ?? '')),
        'email' => trim((string) ($donnees->email ?? '')),
        'arrivee' => trim((string) ($donnees->arrivee ?? '')),
        'depart' => trim((string) ($donnees->depart ?? '')),
        'adultes' => (int) ($donnees->adultes ?? 0),
        'enfants' => (int) ($donnees->enfants ?? 0),
    ];
}

/** Valide une demande et calcule son devis avec les règles déjà portées par src/. */
function evaluerDemande(array $saisie, string $jour, PDO $db): array
{
    $erreurs = [];
    $arrivee = $saisie['arrivee'];
    $depart = $saisie['depart'];
    $idBungalow = $saisie['id_bungalow'];
    $adultes = $saisie['adultes'];
    $enfants = $saisie['enfants'];

    $arriveeValide = Dates::lire($arrivee) !== null;
    $departValide = Dates::lire($depart) !== null;
    if (!$arriveeValide) {
        $erreurs[] = "La date de l'arrive est incorrecte";
    }
    if (!$departValide) {
        $erreurs[] = 'La date de depart est incorrecte';
    }
    if (!$arriveeValide || !$departValide) {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }

    if (Dates::lire($jour) === null) {
        $erreurs[] = 'La date du jour simulée est invalide.';
    } elseif ($jour > $arrivee) {
        $erreurs[] = "La date d' arrive ne doit pas anterieur a la date de Jour simuler";
    }
    if ($arrivee >= $depart) {
        $erreurs[] = "La date d'arrivee doit etre superieur a celle du depart";
    }

    $bungalow = Bungalow::getByid($idBungalow, $db);
    if ($bungalow === false) {
        $erreurs[] = 'Numéro de bungalow inexistant.';
    }
    if ($adultes < 1) {
        $erreurs[] = 'Il faut au moins un adulte.';
    }
    if ($enfants < 0) {
        $erreurs[] = 'Le nombre d’enfants ne peut pas être négatif.';
    }
    if ($bungalow !== false && $enfants >= 0
        && $adultes + intdiv($enfants + 1, 2) > (int) $bungalow['capacite']) {
        $erreurs[] = 'Les nombres de personnes sont superieur au capacite maximale du Bungalow';
    }

    $nombreNuits = Dates::ecartJours($arrivee, $depart);
    if ($nombreNuits > 30) {
        $erreurs[] = 'Un séjour dure 30 nuits au plus.';
    }
    if ($erreurs !== []) {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }

    $nuits = Dates::nuits($arrivee, $depart);
    $minimumNuits = 1;
    foreach ($nuits as $nuit) {
        $moisJour = substr($nuit, 5);
        if ($moisJour >= '12-24' || $moisJour <= '01-01') {
            $minimumNuits = max($minimumNuits, 5);
        }
        if (Tarif::coefficientSaisonNuit($nuit, $db) === 150) {
            $minimumNuits = max($minimumNuits, 3);
        }
    }

    $disponibilite = new Disponibilite($db);
    $disponible = $disponibilite->estDisponible($idBungalow, $arrivee, $depart);
    if (!$disponible) {
        $erreurs[] = 'Bungalow indisponible sur cette période.';
    }
    if ($nombreNuits < $minimumNuits) {
        $erreurs[] = "Ce séjour exige au minimum {$minimumNuits} nuits.";
    }
    if ($erreurs !== []) {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }

    $detail = [];
    $sousTotal = 0;
    foreach ($nuits as $nuit) {
        $prixNuit = Tarif::calculerPrixNuit((int) $bungalow['prix_base'], $nuit, $db);
        $detail[] = [$nuit, $prixNuit];
        $sousTotal += $prixNuit;
    }

    $sejoursTermines = Fidelite::compterSejoursTermines($db, $saisie['email'], $jour);
    $remise = Remise::comparerRemises($sousTotal, $nombreNuits, $sejoursTermines, $nuits, $db);
    $net = (int) $remise['net'];
    $taxe = TaxeSejour::calculer($nombreNuits, $adultes);
    $total = $net + $taxe;
    $acompte = Acompte::calculer($net, $arrivee, $jour);
    $libelleRemise = match ($remise['source']) {
        'longue_duree' => 'Longue durée',
        'fidelite' => 'Fidélité',
        default => 'Aucune',
    };

    return [
        'erreurs' => [],
        'detail' => $detail,
        'lignes' => [
            ['Nombre de nuits', (string) $nombreNuits],
            ['Sous-total', $sousTotal],
            ['Remise ' . $libelleRemise . ' (' . $remise['pct'] . ' %)', (int) $remise['remise']],
            ['Net (hors taxe)', $net],
            ['Taxe de séjour (à payer sur place)', $taxe],
            ['Total', $total],
            ['Acompte à verser en ligne', $acompte],
        ],
        'reservable' => true,
        'montants' => ['net' => $net, 'taxe' => $taxe, 'acompte' => $acompte],
    ];
}

function demande(): void
{
    $donnees = Flight::request()->data;
    $saisie = lireSaisie($donnees);
    $jour = jourDuFormulaire();
    $resultat = evaluerDemande($saisie, $jour, Base::ouvrir());
    $message = null;
    if ($resultat['reservable']) {
        $message = ['type' => 'ok', 'texte' => 'Bungalow disponible.'];
    } elseif (in_array('Bungalow indisponible sur cette période.', $resultat['erreurs'], true)) {
        $message = ['type' => 'erreur', 'texte' => 'Bungalow indisponible sur cette période.'];
        $resultat['erreurs'] = array_values(array_diff(
            $resultat['erreurs'],
            ['Bungalow indisponible sur cette période.']
        ));
    }
    page(['saisie' => $saisie, 'jour' => $jour, 'resultat' => $resultat, 'message' => $message]);
}

function reserver(): void
{
    $donnees = Flight::request()->data;
    $saisie = lireSaisie($donnees);
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $transactionOuverte = false;

    try {
        $db->exec('BEGIN IMMEDIATE');
        $transactionOuverte = true;
        $resultat = evaluerDemande($saisie, $jour, $db);
        if (!$resultat['reservable']) {
            $db->exec('ROLLBACK');
            $transactionOuverte = false;
            $message = ['type' => 'erreur', 'texte' => 'Réservation refusée : vérifiez les erreurs affichées.'];
            page(['saisie' => $saisie, 'jour' => $jour, 'resultat' => $resultat, 'message' => $message]);
            return;
        }

        $insert = $db->prepare(
            'INSERT INTO reservation
             (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
              statut, net, taxe, verse, cree_le)
             VALUES (:bungalow, :nom, :email, :arrivee, :depart, :adultes, :enfants,
                     \'CONFIRMEE\', :net, :taxe, :verse, :cree_le)'
        );
        $insert->execute([
            ':bungalow' => $saisie['id_bungalow'],
            ':nom' => $saisie['nom_client'] !== '' ? $saisie['nom_client'] : 'Client',
            ':email' => $saisie['email'],
            ':arrivee' => $saisie['arrivee'],
            ':depart' => $saisie['depart'],
            ':adultes' => $saisie['adultes'],
            ':enfants' => $saisie['enfants'],
            ':net' => $resultat['montants']['net'],
            ':taxe' => $resultat['montants']['taxe'],
            ':verse' => $resultat['montants']['acompte'],
            ':cree_le' => $jour,
        ]);
        $id = (int) $db->lastInsertId();
        $db->exec('COMMIT');
        $transactionOuverte = false;
        page(['jour' => $jour, 'message' => [
            'type' => 'ok',
            'texte' => "Réservation #{$id} confirmée. Acompte versé : "
                . number_format($resultat['montants']['acompte'], 0, ',', ' ') . ' Ar.',
        ]]);
    } catch (Throwable $e) {
        if ($transactionOuverte) {
            $db->exec('ROLLBACK');
        }
        error_log($e->getMessage());
        page(['saisie' => $saisie, 'jour' => $jour, 'message' => [
            'type' => 'erreur', 'texte' => 'Erreur lors de la réservation.',
        ]]);
    }
}

function annuler(int $id): void
{
    $db = Base::ouvrir();
    $jour = jourDuFormulaire();
    $select = $db->prepare('SELECT * FROM reservation WHERE id = :id');
    $select->execute([':id' => $id]);
    $reservation = $select->fetch();
    $select->closeCursor();

    if ($reservation === false) {
        page(['jour' => $jour, 'message' => ['type' => 'erreur', 'texte' => 'Reservation inconnue.']]);
        return;
    }
    if ($reservation['statut'] === 'ANNULEE') {
        page(['jour' => $jour, 'message' => ['type' => 'erreur', 'texte' => 'Reservation deja annulee.']]);
        return;
    }
    if (Dates::lire($jour) === null) {
        page(['jour' => $jour, 'message' => ['type' => 'erreur', 'texte' => 'Date d’annulation invalide.']]);
        return;
    }
    if ($jour >= $reservation['depart']) {
        page(['jour' => $jour, 'message' => ['type' => 'erreur', 'texte' => 'Impossible : le sejour est deja termine.']]);
        return;
    }

    try {
        $calcul = Annulation::calculer(
            (int) $reservation['net'],
            (int) $reservation['verse'],
            $reservation['arrivee'],
            $jour,
            $db
        );
        $update = $db->prepare(
            'UPDATE reservation SET statut = \'ANNULEE\', penalite = :penalite,
             remboursement = :remboursement, annulee_le = :annulee_le WHERE id = :id AND statut = \'CONFIRMEE\''
        );
        $update->execute([
            ':penalite' => $calcul['penalite'],
            ':remboursement' => $calcul['remboursement'],
            ':annulee_le' => $jour,
            ':id' => $id,
        ]);
        if ($update->rowCount() !== 1) {
            throw new RuntimeException('La réservation a déjà été annulée.');
        }
        page(['jour' => $jour, 'message' => [
            'type' => 'ok',
            'texte' => 'Annulation enregistrée. Pénalité : '
                . number_format($calcul['penalite'], 0, ',', ' ') . ' Ar ; remboursement : '
                . number_format($calcul['remboursement'], 0, ',', ' ') . ' Ar ; reste dû : '
                . number_format($calcul['reste_du'], 0, ',', ' ') . ' Ar.',
        ]]);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        page(['jour' => $jour, 'message' => ['type' => 'erreur', 'texte' => 'Échec de l’annulation.']]);
    }
}

/** Date simulée partagée par le devis, la réservation et l'annulation. */
function jourDuFormulaire(): string
{
    $request = Flight::request();
    $jour = (string) ($request->data->jour ?? $request->query->jour ?? '');
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());
Flight::route('POST /devis', fn () => demande());
Flight::route('POST /reserver', fn () => reserver());
Flight::route('POST /annuler/@id', fn ($id) => annuler((int) $id));

Flight::start();
