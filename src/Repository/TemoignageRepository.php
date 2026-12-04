<?php

namespace App\Repository;

use App\Entity\Temoignage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Temoignage>
 */
class TemoignageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Temoignage::class);
    }

    /**
     * Témoignages validés, les plus récents d'abord.
     *
     * @return list<Temoignage>
     */
    public function findValides(int $limite = 50): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.valide = true')
            ->orderBy('t.date', 'DESC')
            ->setMaxResults($limite)
            ->getQuery()
            ->getResult();
    }

    /**
     * Témoignages d'une œuvre.
     *
     * @return list<Temoignage>
     */
    public function findValidesParOeuvre(int $oeuvreId, int $limite = 20): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.valide = true')
            ->andWhere('t.oeuvre = :oeuvreId')->setParameter('oeuvreId', $oeuvreId)
            ->orderBy('t.date', 'DESC')
            ->setMaxResults($limite)
            ->getQuery()
            ->getResult();
    }

    /**
     * Témoignages en attente de modération.
     *
     * @return list<Temoignage>
     */
    public function findEnAttente(): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.valide = false')
            ->orderBy('t.date', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Nombre de témoignages publiés dans le livre d'or.
     */
    public function countValides(): int
    {
        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.valide = true')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
