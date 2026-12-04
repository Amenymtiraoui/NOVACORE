<?php

namespace App\Repository;

use App\Entity\Exposition;
use App\Enum\TypeExposition;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Exposition>
 */
class ExpositionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Exposition::class);
    }

    /**
     * Expositions permanentes et éphémères ouvertes à la date donnée.
     *
     * @return list<Exposition>
     */
    public function findOuvertes(?\DateTimeImmutable $date = null): array
    {
        $date ??= new \DateTimeImmutable();

        return $this->createQueryBuilder('e')
            ->andWhere('e.type = :permanente OR (e.dateDebut <= :date AND (e.dateFin IS NULL OR e.dateFin >= :date))')
            ->setParameter('permanente', TypeExposition::Permanente->value)
            ->setParameter('date', $date->format('Y-m-d H:i:s'))
            ->orderBy('e.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<Exposition>
     */
    public function findPermanentes(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.type = :type')->setParameter('type', TypeExposition::Permanente->value)
            ->orderBy('e.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<Exposition>
     */
    public function findEphemeres(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.type = :type')->setParameter('type', TypeExposition::Ephemere->value)
            ->orderBy('e.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findOneBySlug(string $slug): ?Exposition
    {
        return $this->findOneBy(['slug' => $slug]);
    }

    /**
     * Une exposition et les œuvres qu'elle présente, sans requête supplémentaire
     * lors de l'affichage de la fiche.
     */
    public function findOneWithOeuvres(string $slug): ?Exposition
    {
        return $this->createQueryBuilder('e')
            ->leftJoin('e.oeuvres', 'o')->addSelect('o')
            ->leftJoin('o.salle', 's')->addSelect('s')
            ->andWhere('e.slug = :slug')->setParameter('slug', $slug)
            ->orderBy('o.annee', 'ASC')
            ->getQuery()
            ->getOneOrNullResult();
    }
}
