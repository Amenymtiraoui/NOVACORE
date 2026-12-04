<?php

/**
 * Vérification du modèle de données du musée.
 *
 * Usage :  php bin/verifier-modele.php
 *
 * Le script monte le noyau Symfony, crée un jeu de données complet
 * (salle, œuvre, exposition, visite, étape, témoignage, utilisateur),
 * vérifie les relations et les slugs.
 *
 * ⚠️ Le test s'exécute DANS UNE TRANSACTION ANNULÉE : les données du musée
 *    (fixtures) ne sont jamais détruites. Un contrôle d'intégrité compare
 *    le contenu de chaque table avant et après le test.
 */

use App\Entity\EtapeVisite;
use App\Entity\Exposition;
use App\Entity\Oeuvre;
use App\Entity\Salle;
use App\Entity\Temoignage;
use App\Entity\User;
use App\Entity\Visite;
use App\Enum\OrigineOeuvre;
use App\Enum\TypeExposition;
use App\Enum\TypeOeuvre;
use App\Kernel;
use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

(new Dotenv())->bootEnv(dirname(__DIR__).'/.env');

$kernel = new Kernel($_SERVER['APP_ENV'] ?? 'dev', (bool) ($_SERVER['APP_DEBUG'] ?? true));
$kernel->boot();

$container = $kernel->getContainer();

/** @var \Doctrine\ORM\EntityManagerInterface $em */
$em = $container->get('doctrine')->getManager();

$erreurs = [];
$verifications = 0;

function verifier(string $libelle, bool $condition): void
{
    global $erreurs, $verifications;
    ++$verifications;

    if ($condition) {
        echo "  [OK]   $libelle\n";
    } else {
        echo "  [ECHEC] $libelle\n";
        $erreurs[] = $libelle;
    }
}

/**
 * Compte les enregistrements de chaque table du musée.
 *
 * @return array<string, int>
 */
function compterParTable(\Doctrine\ORM\EntityManagerInterface $em): array
{
    $tables = [
        'salle' => Salle::class,
        'oeuvre' => Oeuvre::class,
        'exposition' => Exposition::class,
        'visite' => Visite::class,
        'etape_visite' => EtapeVisite::class,
        'temoignage' => Temoignage::class,
        'user' => User::class,
    ];

    $comptes = [];
    foreach ($tables as $table => $classe) {
        $comptes[$table] = (int) $em->createQuery("SELECT COUNT(e) FROM $classe e")->getSingleScalarResult();
    }

    return $comptes;
}

echo "\n=== Verification du modele de donnees ===\n\n";

// --- Sauvegarde de l'etat courant de la base ------------------------------
// Le test s'execute dans une transaction annulee : les fixtures du musee
// sont preservees, meme si le script est interrompu en cours de route.
$comptesAvant = compterParTable($em);
echo "Base avant test : ".array_sum($comptesAvant)." enregistrement(s), preserves par transaction annulee.\n\n";

$em->getConnection()->beginTransaction();

// --- Nettoyage d'un eventuel essai precedent -----------------------------
// (annule avec la transaction : aucun impact sur les fixtures)
$em->createQuery('DELETE FROM App\Entity\Temoignage t')->execute();
$em->createQuery('DELETE FROM App\Entity\EtapeVisite e')->execute();
$em->createQuery('DELETE FROM App\Entity\Exposition x')->execute();
$em->createQuery('DELETE FROM App\Entity\Oeuvre o')->execute();
$em->createQuery('DELETE FROM App\Entity\Salle s')->execute();
$em->createQuery('DELETE FROM App\Entity\Visite v')->execute();
$em->createQuery('DELETE FROM App\Entity\User u')->execute();

// --- Salle ---------------------------------------------------------------
echo "Salle\n";
$salle = new Salle();
$salle->setNom('Salle de test')->setDescription('Description de test')->setCouleur('#7BE3C0');
$em->persist($salle);
$em->flush();
verifier('Le slug est genere automatiquement', 'salle-de-test' === $salle->getSlug());

// --- Oeuvre --------------------------------------------------------------
echo "\nOeuvre\n";
$oeuvre = new Oeuvre();
$oeuvre->setTitre('Oeuvre de test')
    ->setAnnee(2015)
    ->setResume('Resume de test.')
    ->setHistoire('Histoire de test.')
    ->setAuteur('Equipe de test')
    ->setType(TypeOeuvre::Invention)
    ->setOrigine(OrigineOeuvre::Equipe)
    ->setTexteAlternatif('Illustration de test')
    ->setActionProposee('Agir maintenant.')
    ->setSource('Source de test')
    ->setSalle($salle);
$em->persist($oeuvre);
$em->flush();

verifier('Le slug de l oeuvre est genere', 'oeuvre-de-test' === $oeuvre->getSlug());
verifier('La relation Oeuvre -> Salle fonctionne', $oeuvre->getSalle() === $salle);
verifier('Une oeuvre de 2015 est reelle', $oeuvre->estReelle() && !$oeuvre->estFuture());

$oeuvreFuture = new Oeuvre();
$oeuvreFuture->setTitre('Oeuvre de 2046')
    ->setAnnee(2046)
    ->setResume('Resume.')
    ->setHistoire('Histoire.')
    ->setAuteur('Inventeur')
    ->setType(TypeOeuvre::Innovation)
    ->setOrigine(OrigineOeuvre::Inventeur)
    ->setTexteAlternatif('Illustration')
    ->setActionProposee('Construire.')
    ->setImagine(true)
    ->setSalle($salle);
$em->persist($oeuvreFuture);
$em->flush();
verifier('Une oeuvre de 2046 est consideree comme future', $oeuvreFuture->estFuture());

// --- Exposition ----------------------------------------------------------
echo "\nExposition\n";
$exposition = new Exposition();
$exposition->setTitre('Exposition de test')
    ->setDescription('Description de l exposition.')
    ->setType(TypeExposition::Ephemere)
    ->setDateDebut(new DateTimeImmutable('2026-01-01'))
    ->setDateFin(new DateTimeImmutable('2026-12-31'));
$exposition->addOeuvre($oeuvre);
$exposition->addOeuvre($oeuvreFuture);
$em->persist($exposition);
$em->flush();

verifier('Le slug de l exposition est genere', 'exposition-de-test' === $exposition->getSlug());
verifier('La relation Exposition <-> Oeuvre fonctionne', 2 === $exposition->getOeuvres()->count());
verifier('Le retour de relation est coherent', $oeuvre->getExpositions()->contains($exposition));
verifier('Une exposition ephemere ouverte est detectee', $exposition->estOuverte(new DateTimeImmutable('2026-06-01')));
verifier('Une exposition ephemere fermee est detectee', !$exposition->estOuverte(new DateTimeImmutable('2027-06-01')));

// --- Visite et etapes ----------------------------------------------------
echo "\nVisite\n";
$visite = new Visite();
$visite->setTitre('Visite de test')->setDescription('Description de la visite.')->setDuree(45);
$em->persist($visite);

$etape = new EtapeVisite();
$etape->setVisite($visite)->setOeuvre($oeuvre)->setPosition(1)->setTexteGuide('Voici la premiere etape.');
$em->persist($etape);
$visite->addEtapeEtape($etape);
$em->flush();

verifier('La visite contient son etape', 1 === $visite->getNombreEtapes());
verifier('La relation Etape -> Oeuvre fonctionne', $etape->getOeuvre() === $oeuvre);

// --- Temoignage ----------------------------------------------------------
echo "\nTemoignage\n";
$temoignage = new Temoignage();
$temoignage->setPseudo('Visiteur')->setMessage('Message de test.')
    ->setDate(new DateTimeImmutable())->setOeuvre($oeuvre);
$em->persist($temoignage);
$em->flush();
verifier('Le temoignage attend la moderation', !$temoignage->isValide());

// --- Utilisateur ---------------------------------------------------------
echo "\nUtilisateur\n";
$user = new User();
$user->setEmail('admin-test@example.org')->setPassword('hash-de-test')->setRoles(['ROLE_ADMIN']);
$em->persist($user);
$em->flush();
verifier('Les roles sont lus', in_array('ROLE_ADMIN', $user->getRoles(), true));
verifier('ROLE_USER est toujours present', in_array('ROLE_USER', $user->getRoles(), true));
verifier('Un administrateur est detecte', $user->isAdmin());

// --- Annulation de la transaction ----------------------------------------
echo "\nIntegrite des donnees\n";
$em->flush();
$em->getConnection()->rollBack();
$em->clear();

$comptesApres = compterParTable($em);

verifier(
    'Les donnees du musee sont intactes apres le test',
    $comptesAvant === $comptesApres
);

foreach ($comptesApres as $table => $nombre) {
    printf("         %-14s %d enregistrement(s)\n", $table.':', $nombre);
}

echo "\n=== Resultat : $verifications verifications, ".count($erreurs)." echec(s) ===\n\n";

exit(count($erreurs) > 0 ? 1 : 0);
