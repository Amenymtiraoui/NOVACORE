<?php

declare(strict_types=1);

namespace App\Tests\Model;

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
use App\Repository\EtapeVisiteRepository;
use App\Repository\ExpositionRepository;
use App\Repository\OeuvreRepository;
use App\Repository\SalleRepository;
use App\Repository\TemoignageRepository;
use App\Repository\UserRepository;
use App\Repository\VisiteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class ModeleTest extends KernelTestCase
{
    private EntityManagerInterface $em;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->em = self::getContainer()->get(EntityManagerInterface::class);
        $this->em->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        if ($this->em->getConnection()->isTransactionActive()) {
            $this->em->getConnection()->rollBack();
        }
        $this->em->clear();
        parent::tearDown();
    }

    public function testEnumerations(): void
    {
        self::assertCount(4, TypeOeuvre::cases());
        self::assertSame('Découverte', TypeOeuvre::Decouverte->getLabel());
        self::assertArrayHasKey('Invention', TypeOeuvre::getChoices());

        self::assertCount(5, OrigineOeuvre::cases());
        self::assertSame('Hasard heureux', OrigineOeuvre::Hasard->getLabel());
        self::assertArrayHasKey('Collectif', OrigineOeuvre::getChoices());

        self::assertCount(2, TypeExposition::cases());
        self::assertSame('Éphémère', TypeExposition::Ephemere->getLabel());
        self::assertArrayHasKey('Permanente', TypeExposition::getChoices());
    }

    public function testRepositoriesEtFixtures(): void
    {
        $salles = self::getContainer()->get(SalleRepository::class);
        $oeuvres = self::getContainer()->get(OeuvreRepository::class);
        $expositions = self::getContainer()->get(ExpositionRepository::class);
        $visites = self::getContainer()->get(VisiteRepository::class);
        $etapes = self::getContainer()->get(EtapeVisiteRepository::class);
        $temoignages = self::getContainer()->get(TemoignageRepository::class);
        $users = self::getContainer()->get(UserRepository::class);

        self::assertCount(6, $salles->findAllOrdered());
        self::assertSame(55, $oeuvres->count([]));
        self::assertCount(18, $oeuvres->findImaginees());
        self::assertCount(15, $oeuvres->findInsolites());
        self::assertSame(8, $expositions->count([]));
        self::assertNotEmpty($expositions->findOuvertes());
        self::assertSame(4, $visites->count([]));
        self::assertSame(21, $etapes->count([]));
        self::assertSame(6, $temoignages->countValides());
        self::assertCount(2, $temoignages->findEnAttente());
        self::assertSame(1, $users->count([]));
    }

    public function testEntitesRelationsEtSlugs(): void
    {
        $salle = (new Salle())
            ->setNom('Salle unitaire')
            ->setDescription('Description de salle unitaire')
            ->setCouleur('#7BE3C0');
        $this->em->persist($salle);
        $this->em->flush();

        self::assertSame('salle-unitaire', $salle->getSlug());

        $oeuvre = (new Oeuvre())
            ->setTitre('Oeuvre unitaire reelle')
            ->setAnnee(2020)
            ->setResume('Resume unitaire.')
            ->setHistoire('Histoire unitaire.')
            ->setAuteur('Auteur unitaire')
            ->setType(TypeOeuvre::Invention)
            ->setOrigine(OrigineOeuvre::Equipe)
            ->setTexteAlternatif('Illustration unitaire')
            ->setSource('Source verifiee')
            ->setActionProposee('Action unitaire.')
            ->setSalle($salle);
        $this->em->persist($oeuvre);

        $oeuvreFuture = (new Oeuvre())
            ->setTitre('Oeuvre unitaire future')
            ->setAnnee(2042)
            ->setResume('Resume futur.')
            ->setHistoire('Histoire future.')
            ->setAuteur('Collectif')
            ->setType(TypeOeuvre::Innovation)
            ->setOrigine(OrigineOeuvre::Collectif)
            ->setTexteAlternatif('Illustration future')
            ->setImagine(true)
            ->setActionProposee('Construire.')
            ->setSalle($salle);
        $this->em->persist($oeuvreFuture);

        $exposition = (new Exposition())
            ->setTitre('Exposition unitaire')
            ->setDescription('Description exposition unitaire')
            ->setType(TypeExposition::Ephemere)
            ->setDateDebut(new \DateTimeImmutable('2026-01-01'))
            ->setDateFin(new \DateTimeImmutable('2026-12-31'))
            ->addOeuvre($oeuvre);
        $this->em->persist($exposition);

        $visite = (new Visite())
            ->setTitre('Visite unitaire')
            ->setSlug('visite-unitaire')
            ->setDescription('Description visite unitaire')
            ->setDuree(30);
        $this->em->persist($visite);

        $etape = (new EtapeVisite())
            ->setVisite($visite)
            ->setOeuvre($oeuvre)
            ->setPosition(1)
            ->setTexteGuide('Etape unitaire.');
        $visite->addEtapeEtape($etape);
        $this->em->persist($etape);

        $temoignage = (new Temoignage())
            ->setPseudo('Visiteur test')
            ->setMessage('Message unitaire.')
            ->setOeuvre($oeuvre);
        $this->em->persist($temoignage);

        $user = (new User())
            ->setEmail('testeur@musee-humanite.fr')
            ->setPassword('empreinte')
            ->setRoles(['ROLE_ADMIN']);
        $this->em->persist($user);

        $this->em->flush();

        self::assertTrue($oeuvre->estReelle());
        self::assertFalse($oeuvre->estFuture());
        self::assertTrue($oeuvreFuture->estFuture());
        self::assertSame($salle, $oeuvre->getSalle());
        self::assertTrue($oeuvre->getExpositions()->contains($exposition));
        self::assertTrue($exposition->estOuverte(new \DateTimeImmutable('2026-06-01')));
        self::assertFalse($exposition->estOuverte(new \DateTimeImmutable('2027-01-01')));
        self::assertSame(1, $visite->getNombreEtapes());
        self::assertSame($oeuvre, $etape->getOeuvre());
        self::assertFalse($temoignage->isValide());
        self::assertTrue($user->isAdmin());
        self::assertContains('ROLE_USER', $user->getRoles());
    }

    public function testSuppressionsEnCascade(): void
    {
        $salle = (new Salle())
            ->setNom('Salle cascade')
            ->setDescription('Pour tester la suppression en cascade')
            ->setCouleur('#86E1FC');
        $this->em->persist($salle);

        $oeuvre = (new Oeuvre())
            ->setTitre('Oeuvre cascade')
            ->setAnnee(2019)
            ->setResume('Resume')
            ->setHistoire('Histoire')
            ->setAuteur('Auteur')
            ->setType(TypeOeuvre::Decouverte)
            ->setOrigine(OrigineOeuvre::Savant)
            ->setTexteAlternatif('Alt')
            ->setSource('Source')
            ->setActionProposee('Action')
            ->setSalle($salle);
        $salle->addOeuvre($oeuvre);
        $this->em->persist($oeuvre);

        $visite = (new Visite())
            ->setTitre('Visite cascade')
            ->setSlug('visite-cascade')
            ->setDescription('Description visite cascade')
            ->setDuree(20);
        $this->em->persist($visite);

        $etape = (new EtapeVisite())
            ->setVisite($visite)
            ->setOeuvre($oeuvre)
            ->setPosition(1)
            ->setTexteGuide('Texte etape');
        $visite->addEtapeEtape($etape);
        $this->em->persist($etape);

        $temoignage = (new Temoignage())
            ->setPseudo('Auteur temoignage')
            ->setMessage('Temoignage rattache a l oeuvre')
            ->setOeuvre($oeuvre);
        $this->em->persist($temoignage);

        $this->em->flush();

        $oeuvreId = $oeuvre->getId();
        $etapeId = $etape->getId();
        $temoignageId = $temoignage->getId();

        // Supprimer la visite supprime ses etapes en cascade.
        $this->em->remove($visite);
        $this->em->flush();
        $this->em->clear();

        self::assertNull($this->em->find(EtapeVisite::class, $etapeId));
        self::assertNotNull($this->em->find(Oeuvre::class, $oeuvreId));

        // Supprimer la salle supprime ses oeuvres et les temoignages lies par cascade ORM.
        $salleRelue = $this->em->find(Salle::class, $salle->getId());
        self::assertNotNull($salleRelue);
        $this->em->remove($salleRelue);
        $this->em->flush();
        $this->em->clear();

        self::assertNull($this->em->find(Oeuvre::class, $oeuvreId));
        self::assertNull($this->em->find(Temoignage::class, $temoignageId));
    }
}
