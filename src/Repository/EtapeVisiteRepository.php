<?php

namespace App\Repository;

use App\Entity\EtapeVisite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EtapeVisite>
 */
class EtapeVisiteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EtapeVisite::class);
    }

    /**
     * Étapes d'une visite, triées par position.
     *
     * @return list<EtapeVisite>
     */
    public function findByVisite(int $visiteId): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.visite = :visiteId')->setParameter('visiteId', $visiteId)
            ->orderBy('e.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Prochaine position libre dans une visite.
     */
    public function nextPosition(int $visiteId): int
    {
        $max = $this->createQueryBuilder('e')
            ->select('MAX(e.position)')
            ->andWhere('e.visite = :visiteId')->setParameter('visiteId', $visiteId)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $max + 1;
    }
}
