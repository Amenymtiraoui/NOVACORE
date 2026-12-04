<?php

namespace App\DataFixtures;

use App\Entity\EtapeVisite;
use App\Entity\Exposition;
use App\Entity\Oeuvre;
use App\Entity\Salle;
use App\Entity\Temoignage;
use App\Entity\User;
use App\Entity\Visite;
use App\Enum\TypeOeuvre;
use App\Service\Illustrationneur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Jeu de données de démonstration du musée.
 *
 * Commande : php bin/console doctrine:fixtures:load
 *
 * Le chargement est idempotent : les tables sont purgées avant d'être
 * ré-alimentées, et les illustrations SVG sont régénérées.
 */
class AppFixtures extends Fixture
{
    /** Identifiants du compte administrateur de démonstration. */
    public const ADMIN_EMAIL = 'admin@musee-humanite.fr';
    public const ADMIN_PASSWORD = 'musee2026';

    /** Credit affiche sous chaque illustration. */
    public const CREDIT_ILLUSTRATION = 'Illustration originale — Musée de l’Humanité';

    public function __construct(
        private readonly UserPasswordHasherInterface $hasher,
        private readonly Illustrationneur $illustrationneur,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $this->manager = $manager;

        $this->vider();

        $salles = $this->chargerSalles();
        $oeuvres = $this->chargerOeuvres($salles);
        $this->chargerExpositions($oeuvres);
        $this->chargerVisites($oeuvres);
        $this->chargerTemoignages($oeuvres);
        $this->chargerAdministrateur();

        $this->manager->flush();
    }

    /** Gestionnaire d'entites, injecte a l execution de load(). */
    private ObjectManager $manager;

    /**
     * Vide toutes les tables du musée (dans l'ordre des dépendances).
     */
    private function vider(): void
    {
        $tables = [
            'EtapeVisite', 'Exposition', 'Oeuvre', 'Salle', 'Temoignage',
            'Visite', 'User',
        ];

        foreach ($tables as $table) {
            $this->manager->createQuery('DELETE FROM App\Entity\\'.$table.' e')->execute();
        }

        $this->manager->clear();
    }

    /**
     * @return array<string, Salle> slug => salle
     */
    private function chargerSalles(): array
    {
        $donnees = require __DIR__.'/data/salles.php';
        $salles = [];

        foreach ($donnees as $donnee) {
            $salle = new Salle();
            $salle->setNom($donnee['nom'])
                ->setDescription($donnee['description'])
                ->setCouleur($donnee['couleur']);

            $this->manager->persist($salle);
            $salles[$donnee['slug']] = $salle;
        }

        $this->manager->flush();

        // Les illustrations de salle sont générées après l'attribution des slugs.
        foreach ($salles as $slug => $salle) {
            $salle->setImage($this->illustrationneur->genererSalle($slug, $salle->getCouleur()));
            $this->manager->persist($salle);
        }

        $this->manager->flush();

        return $salles;
    }

    /**
     * @param array<string, Salle> $salles
     *
     * @return array<string, Oeuvre> titre => œuvre
     */
    private function chargerOeuvres(array $salles): array
    {
        $oeuvres = [];

        foreach (glob(__DIR__.'/data/oeuvres/*.php') ?: [] as $fichier) {
            foreach (require $fichier as $donnee) {
                $oeuvre = new Oeuvre();
                $oeuvre->setTitre($donnee['titre'])
                    ->setAnnee((int) $donnee['annee'])
                    ->setResume($donnee['resume'])
                    ->setHistoire($donnee['histoire'])
                    ->setAuteur($donnee['auteur'])
                    ->setType($donnee['type'])
                    ->setOrigine($donnee['origine'])
                    ->setTexteAlternatif($donnee['texteAlternatif'])
                    ->setSource($donnee['source'])
                    ->setImagine((bool) ($donnee['imagine'] ?? false))
                    ->setInsolite((bool) ($donnee['insolite'] ?? false))
                    ->setActionProposee($donnee['actionProposee'])
                    ->setSalle($salles[$this->salleDuFichier(basename($fichier, '.php'))]);

                $this->manager->persist($oeuvre);
                $oeuvres[$donnee['titre']] = $oeuvre;
            }
        }

        $this->manager->flush();

        // Illustrations : elles dépendent du slug, attribue a la purge.
        foreach ($oeuvres as $oeuvre) {
            $couleur = $oeuvre->getSalle()?->getCouleur() ?? '#7DA9FF';
            $motif = match ($oeuvre->getType()) {
                TypeOeuvre::Invention => Illustrationneur::MOTIF_INVENTION,
                TypeOeuvre::Decouverte => Illustrationneur::MOTIF_DECOUVERTE,
                TypeOeuvre::Innovation => Illustrationneur::MOTIF_INNOVATION,
                default => Illustrationneur::MOTIF_AVENTURE,
            };

            $oeuvre->setImage($this->illustrationneur->genererOeuvre($oeuvre->getSlug(), $couleur, $motif));
            $oeuvre->setCreditImage(self::CREDIT_ILLUSTRATION);
            $this->manager->persist($oeuvre);
        }

        $this->manager->flush();

        return $oeuvres;
    }

    /**
     * Associe le nom d'un fichier d'œuvres au slug de sa salle.
     */
    private function salleDuFichier(string $nomFichier): string
    {
        return match ($nomFichier) {
            'sante' => 'sante',
            'climat-et-energie' => 'climat-et-energie',
            'espace' => 'espace',
            'numerique-et-ia' => 'numerique-et-ia',
            'solidarite-et-societe' => 'solidarite-et-societe',
            default => 'hasards-heureux',
        };
    }

    /**
     * @param array<string, Oeuvre> $oeuvres
     */
    private function chargerExpositions(array $oeuvres): void
    {
        $donnees = require __DIR__.'/data/expositions.php';

        foreach ($donnees as $donnee) {
            $exposition = new Exposition();
            $exposition->setTitre($donnee['titre'])
                ->setDescription($donnee['description'])
                ->setType($donnee['type'])
                ->setDateDebut(new \DateTimeImmutable($donnee['dateDebut']))
                ->setDateFin(null !== $donnee['dateFin'] ? new \DateTimeImmutable($donnee['dateFin']) : null);

            foreach ($donnee['oeuvres'] as $titre) {
                if (isset($oeuvres[$titre])) {
                    $exposition->addOeuvre($oeuvres[$titre]);
                }
            }

            $this->manager->persist($exposition);
        }

        $this->manager->flush();
    }

    /**
     * @param array<string, Oeuvre> $oeuvres
     */
    private function chargerVisites(array $oeuvres): void
    {
        $donnees = require __DIR__.'/data/visites.php';

        foreach ($donnees as $donnee) {
            $visite = new Visite();
            $visite->setTitre($donnee['titre'])
                ->setDescription($donnee['description'])
                ->setDuree((int) $donnee['duree']);

            $this->manager->persist($visite);

            $position = 1;
            foreach ($donnee['etapes'] as $donneeEtape) {
                if (!isset($oeuvres[$donneeEtape['oeuvre']])) {
                    continue;
                }

                $etape = new EtapeVisite();
                $etape->setVisite($visite)
                    ->setOeuvre($oeuvres[$donneeEtape['oeuvre']])
                    ->setPosition($position++)
                    ->setTexteGuide($donneeEtape['texteGuide']);

                $this->manager->persist($etape);
                $visite->addEtapeEtape($etape);
            }
        }

        $this->manager->flush();
    }

    /**
     * @param array<string, Oeuvre> $oeuvres
     */
    private function chargerTemoignages(array $oeuvres): void
    {
        $temoignages = [
            ['pseudo' => 'Camille', 'message' => "J'ai fait la visite du tour des six salles en entier. Je suis sortie avec une liste de trois questions à poser à mon équipe lundi matin.", 'oeuvre' => 'CRISPR-Cas9 : le molécule qui devient ciseaux', 'valide' => true, 'decalage' => '-2 days'],
            ['pseudo' => 'Yanis', 'message' => "La partie sur les ondes gravitationnelles m'a fasciné. Je ne croyais pas qu'un jeu pouvait remplacer des années de calcul.", 'oeuvre' => 'Gravity Spy : écouter les ondes gravitationnelles', 'valide' => true, 'decalage' => '-5 days'],
            ['pseudo' => 'Fatou', 'message' => "J'ai trouvé la page sur le rapport Stern grâce à un exposé. Je l'ai lu en entier, c'est moins long que je croyais.", 'oeuvre' => 'Le rapport Stern : le prix du changement climatique chiffré', 'valide' => true, 'decalage' => '-7 days'],
            ['pseudo' => 'Thomas', 'message' => "Passé trois heures à lire les fiches d'œuvres. La partie sur les vaccins à ARN messager m'a laissé pensif.", 'oeuvre' => 'Les vaccins à ARN messager : la biologie dans la poste', 'valide' => true, 'decalage' => '-9 days'],
            ['pseudo' => 'Nadia', 'message' => "Bravo pour les textes accessibles, on sent l'effort. Le contrôle du contraste m'a beaucoup aidé.", 'oeuvre' => 'AlphaGo : la machine qui joue', 'valide' => true, 'decalage' => '-12 days'],
            ['pseudo' => 'Lucas', 'message' => "J'ai testé la section « Et vous ? » avec mes élèves de collège, c'est le moment qu'ils préfère. Merci.", 'oeuvre' => 'Le microcrédit : le prêt de la dernière chance', 'valide' => true, 'decalage' => '-15 days'],
            ['pseudo' => 'Inès', 'message' => "Une question : les œuvres marquées « Imaginé » sont-elles vraiment des fictions ? Ce n'est pas très clair.", 'oeuvre' => 'Le vaccin polygénique unique', 'valide' => false, 'decalage' => '-1 days'],
            ['pseudo' => 'Marc', 'message' => "Super musée, mais la recherche ne trouve rien quand je cherche par année. J'espère que ce sera corrigé.", 'oeuvre' => 'Le LHC s’allume', 'valide' => false, 'decalage' => '-3 days'],
        ];

        foreach ($temoignages as $donnee) {
            $temoignage = new Temoignage();
            $temoignage->setPseudo($donnee['pseudo'])
                ->setMessage($donnee['message'])
                ->setDate(new \DateTimeImmutable($donnee['decalage']))
                ->setValide($donnee['valide'])
                ->setOeuvre($oeuvres[$donnee['oeuvre']] ?? null);

            $this->manager->persist($temoignage);
        }

        $this->manager->flush();
    }

    /**
     * Compte administrateur de démonstration.
     */
    private function chargerAdministrateur(): void
    {
        $user = new User();
        $user->setEmail(self::ADMIN_EMAIL)
            ->setRoles(['ROLE_ADMIN'])
            ->setPassword($this->hasher->hashPassword($user, self::ADMIN_PASSWORD));

        $this->manager->persist($user);
        $this->manager->flush();
    }
}
