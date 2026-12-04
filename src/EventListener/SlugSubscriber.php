<?php

namespace App\EventListener;

use App\Entity\Exposition;
use App\Entity\Oeuvre;
use App\Entity\Salle;
use App\Entity\Visite;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\String\Slugger\AsciiSlugger;

/**
 * Génère et maintient les identifiants d'URL (slugs) des salles, œuvres et
 * expositions.
 *
 * Le slug est déduit du nom ou du titre, translittéré en ASCII, et rendu unique
 * en ajoutant un suffixe numérique si nécessaire (-2, -3, ...).
 */
#[AsDoctrineListener(event: Events::prePersist)]
#[AsDoctrineListener(event: Events::preUpdate)]
class SlugSubscriber implements EventSubscriber
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly AsciiSlugger $slugger = new AsciiSlugger(),
    ) {
    }

    public function getSubscribedEvents(): array
    {
        return [Events::prePersist, Events::preUpdate];
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $this->assignerSlug($args->getObject());
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $this->assignerSlug($args->getObject());
    }

    private function assignerSlug(object $objet): void
    {
        if ($objet instanceof Salle) {
            $this->genererSlug($objet, $objet->getNom());
        } elseif ($objet instanceof Oeuvre) {
            $this->genererSlug($objet, $objet->getTitre());
        } elseif ($objet instanceof Exposition) {
            $this->genererSlug($objet, $objet->getTitre());
        } elseif ($objet instanceof Visite) {
            $this->genererSlug($objet, $objet->getTitre());
        }
    }

    /**
     * Construit un slug unique à partir d'une source textuelle.
     *
     * Le slug n'est généré que s'il est vide. Un slug saisi manuellement
     * dans l'administration est conservé tel quel : les adresses du musée
     * restent stables même quand le titre change. Vider le champ relance
     * la génération automatique à partir du titre.
     */
    private function genererSlug(object $entite, string $source): void
    {
        $slugActuel = trim($entite->getSlug());

        if ('' !== $slugActuel) {
            return;
        }

        $base = $this->slugger->slug($source)->lower()->toString();

        if ('' === $base) {
            $base = 'element';
        }

        $slug = $base;
        $suffixe = 2;

        while ($this->existeDeja($entite, $slug)) {
            $slug = $base.'-'.$suffixe;
            ++$suffixe;
        }

        $entite->setSlug($slug);
    }

    private function existeDeja(object $entite, string $slug): bool
    {
        $existant = $this->entityManager
            ->getRepository($entite::class)
            ->findOneBy(['slug' => $slug]);

        if (null === $existant) {
            return false;
        }

        // L'entité elle-même ne compte pas comme un conflit.
        return $existant !== $entite;
    }
}
