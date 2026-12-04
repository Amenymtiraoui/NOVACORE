<?php

namespace App\Repository;

use App\Entity\Visite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Visite>
 */
class VisiteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Visite::class);
    }

    /**
     * @return list<Visite>
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('v')
            ->orderBy('v.duree', 'ASC')
            ->addOrderBy('v.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findOneWithEtapes(string $slug): ?Visite
    {
        return $this->createQueryBuilder('v')
            ->leftJoin('v.etapes', 'e')->addSelect('e')
            ->leftJoin('e.oeuvre', 'o')->addSelect('o')
            ->andWhere('v.slug = :slug')->setParameter('slug', $slug)
            ->orderBy('e.position', 'ASC')
            ->getQuery()
            ->getOneOrNullResult();
    }
}
