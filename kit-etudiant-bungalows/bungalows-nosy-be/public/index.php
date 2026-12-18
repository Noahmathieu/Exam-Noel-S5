<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Bungalow;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\Fidelite;
use Bungalows\Remise;
use Bungalows\Tarif;
use Bungalows\TaxeSejour;
use Bungalows\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): void
{

    $erreurs = [];
    $d = Flight::request()->data;
    $id_bungalow = (int) $d->id_bungalow;
    $date_arrive = (string) $d->arrivee;
    $date_depart = (string) $d->depart;
    $adultes = (int) $d->adultes;
    $enfants = (int) $d->enfants;


    if (!dateValide($date_arrive)){
        $erreurs[] = "La date de l'arrive est incorrecte";
    }
    if (!dateValide($date_depart)){
        $erreurs[] = "La date de depart est incorrecte";
    }
    if (jourDuFormulaire() > $date_arrive){
        $erreurs[] = "La date d' arrive ne doit pas anterieur a la date de Jour simuler";
    }
    if ($date_arrive >= $date_depart){
        $erreurs[] = "La date d'arrivee doit etre superieur a celle du depart";
    }
    $messageR2 = null;
    if ($erreurs === []) {
        $dispo = new Disponibilite(Base::ouvrir());
        $messageR2 = $dispo->estDisponible((int)$d->id_bungalow, $date_arrive, $date_depart)
            ? ['type' => 'ok', 'texte' => 'Bungalow disponible.']
            : ['type' => 'erreur', 'texte' => 'Bungalow indisponible sur cette période.'];
    }

    $capacity = Bungalow::checkCapacity($id_bungalow);
    $personneEnfants = (int)($enfants/2);
    $totalPersonne = $adultes + $personneEnfants;

    if ($totalPersonne > $capacity['capacite']){
        $erreurs[] = "Les nombres de personnes sont superieur au capacite maximale du Bungalow";
    }
    $nombreJourMax = 30;
    if ((abs(Dates::ecartJours($date_arrive, $date_depart)) > $nombreJourMax) && $adultes === 0){
        $erreurs[] = "Un séjour dure 30 nuits au plus. Il faut au moins un adulte";
    }

    $bungalow = Bungalow::getByid($id_bungalow);

    $prix = null;
$minimumNuits = 1;
$nombreNuits = Dates::ecartJours($date_arrive, $date_depart);

if ($erreurs === []) {
    $prix = 0;
    foreach (Dates::nuits($date_arrive, $date_depart) as $nuit) {
        $saison = Bungalow::saisonPrix($nuit);

        if ($saison === false) {
            $erreurs[] = "Aucune saison trouvée pour la nuit du $nuit.";
            $prix = null;
            break;
        }

        $moisJour = substr($nuit, 5);
        if ($moisJour >= '12-24' || $moisJour <= '01-01') {
            $minimumNuits = max($minimumNuits, 5);
        }
        if ((int) $saison['pourcentage'] === 150) {
            $minimumNuits = max($minimumNuits, 3);
        }

        $jourSemaine = (int) Dates::lire($nuit)->format('N');
        $pourcentageWeekend = ($jourSemaine === 5 || $jourSemaine === 6) ? 120 : 100;

        $prixNuit = intdiv(
            (int) $bungalow['prix_base']
            * (int) $saison['pourcentage']
            * $pourcentageWeekend
            + 5000,
            10000
        );

        $prix += $prixNuit;
    }

    if ($prix !== null && $nombreNuits < $minimumNuits) {
        $erreurs[] = "Ce séjour exige au minimum $minimumNuits nuits.";
        $prix = null;
    }
}

    page([
        'saisie' => [
            'id_bungalow' => (int) $d->id_bungalow,
            'nom_client' => trim((string) $d->nom_client),
            'email' => trim((string) $d->email),
            'arrivee' => $date_arrive,
            'depart' => $date_depart,
            'adultes' => (int) $d->adultes,
            'enfants' => (int) $d->enfants,
        ],
        'message' => $messageR2 ?? $erreurs,
        'prix_final' => $prix
    ]);
}

function dateValide(string $date): bool
{
    $resp = DateTime::createFromFormat('!Y-m-d', $date);
    return $resp !== false && $resp->format('Y-m-d') === $date;
}
/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

function annuler(int $id): void
{
    $db = Base::ouvrir();
    $dateAnnulation = jourDuFormulaire();

    $requete = $db->prepare('SELECT * FROM reservation WHERE id = :id');
    $requete->execute([':id' => $id]);
    $reservation = $requete->fetch();

    if ($reservation === false) {
        page(['message' => ['type' => 'erreur', 'texte' => 'Reservation inconnue.']]);
        return;
    }

    if ($reservation['statut'] === 'ANNULEE') {
        page(['message' => ['type' => 'erreur', 'texte' => 'Reservation deja annulee.']]);
        return;
    }

    if ($dateAnnulation >= $reservation['depart']) {
        page(['message' => ['type' => 'erreur', 'texte' => 'Impossible : le sejour est deja termine.']]);
        return;
    }

    $calcul = Annulation::calculer((int) $reservation['net'],(int) $reservation['verse'],$reservation['arrivee'],$dateAnnulation);

    $penalite = $calcul['penalite'];
    $remboursement = $calcul['remboursement'];
    $resteDu = $calcul['reste_du'];
}

Flight::route('POST /annuler/@id', fn ($id) => annuler((int) $id));
Flight::route('GET /', fn () => page());
Flight::route('POST /devis', fn () => demande());
Flight::route('POST /reserver', fn () => page());
Flight::route('POST /reserver', function () use ($pdo) {
    $data = Flight::request()->data;
    $bungalowId = (int) $data->bungalow_id;
    $email = mb_strtolower(trim((string) $data->email));
    $arrivee = (string) $data->arrivee;
    $depart = (string) $data->depart;
    $adultes = (int) $data->adultes;
    $dateJour = date('Y-m-d');

    if ($bungalowId <= 0 || $email === '' || $arrivee >= $depart || $adultes < 0) {
        Flight::json(['ok' => false, 'erreur' => 'Paramètres invalides.'], 400);
        return;
    }

    $nuits = Dates::listerNuits($arrivee, $depart);
    $nbNuits = count($nuits);
    $sousTotal = Tarif::calculerSousTotal($pdo, $bungalowId, $nuits);
    $sejours = Fidelite::compterSejoursTermines($pdo, $email, $dateJour);
    $net = Remise::appliquerRemise($sousTotal, $nbNuits, $sejours, $nuits);
    $taxe = TaxeSejour::calculer($nbNuits, $adultes);
    $acompte = Acompte::calculer($net, $arrivee, $dateJour);

    $disponibilite = new Disponibilite($pdo);
    $enTransaction = false;

    try {
        $pdo->exec('BEGIN IMMEDIATE');
        $enTransaction = true;

        $sql = 'SELECT id FROM bungalow WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $bungalowId]);
        if ($stmt->fetchColumn() === false) {
            $pdo->rollBack();
            Flight::json(['ok' => false, 'erreur' => 'Bungalow introuvable.'], 404);
            return;
        }

        if (!$disponibilite->estDisponible($bungalowId, $arrivee, $depart)) {
            $pdo->rollBack();
            Flight::json(['ok' => false, 'erreur' => 'Bungalow indisponible sur ces dates.'], 409);
            return;
        }

        $sql = 'INSERT INTO reservation (id_bungalow, email, arrivee, depart, adultes, montant_net, taxe_sejour, montant_verse, statut) VALUES (:id_bungalow, :email, :arrivee, :depart, :adultes, :net, :taxe, :verse, \'CONFIRMEE\')';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id_bungalow' => $bungalowId,
            ':email' => $email,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
            ':adultes' => $adultes,
            ':net' => $net,
            ':taxe' => $taxe,
            ':verse' => $acompte,
        ]);

        $id = (int) $pdo->lastInsertId();
        $pdo->commit();
        $enTransaction = false;

        Flight::json([
            'ok' => true,
            'id' => $id,
            'net' => $net,
            'taxe_sejour' => $taxe,
            'montant_verse' => $acompte,
        ], 201);
    } catch (Throwable $e) {
        if ($enTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        Flight::json(['ok' => false, 'erreur' => 'Erreur lors de la réservation.'], 500);
    }
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
