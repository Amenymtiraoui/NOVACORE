<?php

namespace App\Repository;

use App\Entity\Oeuvre;
use App\Entity\Salle;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Oeuvre>
 */
class OeuvreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Oeuvre::class);
    }

    /**
     * Recherche filtrée : mot-clé, année, salle, type, origine.
     *
     * @param array{q?:?string, annee?:?int, anneeMin?:?int, anneeMax?:?int,
     *              salle?:?Salle, type?:?string, origine?:?string, insolite?:?bool,
     *              imagine?:?bool} $filtres
     *
     * @return list<Oeuvre>
     */
    public function findByFiltres(array $filtres = [], ?int $limite = null, int $offset = 0): array
    {
        $qb = $this->createQueryBuilder('o')
            ->leftJoin('o.salle', 's')->addSelect('s')
            ->orderBy('o.annee', 'DESC')
            ->addOrderBy('o.titre', 'ASC');

        $qb = $this->appliquerFiltres($qb, $filtres);

        if ($limite !== null) {
            $qb->setMaxResults($limite);
        }

        if ($offset > 0) {
            $qb->setFirstResult($offset);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Compte le nombre d'œuvres correspondant aux mêmes filtres.
     *
     * @param array<string, mixed> $filtres
     */
    public function countByFiltres(array $filtres = []): int
    {
        $qb = $this->appliquerFiltres($this->createQueryBuilder('o'), $filtres);

        return (int) $qb->select('COUNT(o.id)')->getQuery()->getSingleScalarResult();
    }

    /**
     * Applique les filtres à une requête, en lecture comme en comptage.
     *
     * @param array<string, mixed> $filtres
     */
    private function appliquerFiltres(QueryBuilder $qb, array $filtres): QueryBuilder
    {
        if (!empty($filtres['q'])) {
            $qb->andWhere('o.titre LIKE :q OR o.resume LIKE :q OR o.auteur LIKE :q OR o.histoire LIKE :q')
                ->setParameter('q', '%'.$filtres['q'].'%');
        }

        if (!empty($filtres['annee'])) {
            $qb->andWhere('o.annee = :annee')->setParameter('annee', (int) $filtres['annee']);
        }

        if (isset($filtres['anneeMin']) && $filtres['anneeMin'] !== null) {
            $qb->andWhere('o.annee >= :anneeMin')->setParameter('anneeMin', (int) $filtres['anneeMin']);
        }

        if (isset($filtres['anneeMax']) && $filtres['anneeMax'] !== null) {
            $qb->andWhere('o.annee <= :anneeMax')->setParameter('anneeMax', (int) $filtres['anneeMax']);
        }

        if (!empty($filtres['salle'])) {
            $qb->andWhere('o.salle = :salle')->setParameter('salle', $filtres['salle']);
        }

        if (!empty($filtres['type'])) {
            $qb->andWhere('o.type = :type')->setParameter('type', $filtres['type']);
        }

        if (!empty($filtres['origine'])) {
            $qb->andWhere('o.origine = :origine')->setParameter('origine', $filtres['origine']);
        }

        if (isset($filtres['insolite']) && $filtres['insolite'] !== null) {
            $qb->andWhere('o.insolite = :insolite')->setParameter('insolite', (bool) $filtres['insolite']);
        }

        if (isset($filtres['imagine']) && $filtres['imagine'] !== null) {
            $qb->andWhere('o.imagine = :imagine')->setParameter('imagine', (bool) $filtres['imagine']);
        }

        return $qb;
    }

    /**
     * Œuvres d'une salle, triées par année.
     *
     * @return list<Oeuvre>
     */
    public function findBySalle(Salle $salle): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.salle = :salle')->setParameter('salle', $salle)
            ->orderBy('o.annee', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Œuvres d'une année donnée.
     *
     * @return list<Oeuvre>
     */
    public function findByAnnee(int $annee): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.annee = :annee')->setParameter('annee', $annee)
            ->orderBy('o.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Œuvres marquées « Imaginé » (années futures).
     *
     * @return list<Oeuvre>
     */
    public function findImaginees(?int $limite = null): array
    {
        $qb = $this->createQueryBuilder('o')
            ->leftJoin('o.salle', 's')->addSelect('s')
            ->andWhere('o.imagine = true')
            ->orderBy('o.annee', 'ASC');

        if ($limite !== null) {
            $qb->setMaxResults($limite);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Les œuvres vedettes de l'accueil : une sélection du curator.
     *
     * La sélection est faite par slug (et non par identifiant) pour rester
     * stable d'une base à l'autre et facile à relire. Un slug introuvable est
     * simplement ignoré : l'accueil ne casse jamais.
     *
     * @return list<Oeuvre>
     */
    public function findVedettes(int $limite = 6): array
    {
        $slugs = [
            'crispr-cas9-le-molecule-qui-devient-ciseaux',
            'le-boson-de-higgs-la-particule-qui-donne-la-masse',
            'les-vaccins-a-arn-messager-la-biologie-dans-la-poste',
            'alphafold-la-forme-de-deux-cents-millions-de-proteines',
            'le-regard-de-l-infrarouge-les-premieres-images-du-james-webb',
            'l-ignition-la-fusion-nucleaire-atteinte',
        ];

        if ($limite < 1) {
            return [];
        }

        $oeuvres = $this->createQueryBuilder('o')
            ->leftJoin('o.salle', 's')->addSelect('s')
            ->andWhere('o.slug IN (:slugs)')
            ->setParameter('slugs', $slugs)
            ->getQuery()
            ->getResult();

        // On réordonne selon l'ordre du curator, et non selon l'année.
        $parSlug = [];
        foreach ($oeuvres as $oeuvre) {
            $parSlug[$oeuvre->getSlug()] = $oeuvre;
        }

        $vedettes = [];
        foreach ($slugs as $slug) {
            if (isset($parSlug[$slug])) {
                $vedettes[] = $parSlug[$slug];
            }
        }

        return array_slice($vedettes, 0, $limite);
    }

    /**
     * Les autres œuvres de la même salle : les « œuvres liées » d'une fiche.
     *
     * @return list<Oeuvre>
     */
    public function findLiees(Salle $salle, Oeuvre $excludee, int $limite = 4): array
    {
        if (null === $salle || null === $excludee->getId()) {
            return [];
        }

        return $this->createQueryBuilder('o')
            ->leftJoin('o.salle', 's')->addSelect('s')
            ->andWhere('o.salle = :salle')
            ->andWhere('o.id <> :excludee')
            ->setParameter('salle', $salle)
            ->setParameter('excludee', $excludee->getId())
            ->orderBy('o.annee', 'ASC')
            ->setMaxResults($limite)
            ->getQuery()
            ->getResult();
    }

    /**
     * Œuvres de la collection insolite.
     *
     * @return list<Oeuvre>
     */
    public function findInsolites(): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.insolite = true')
            ->orderBy('o.annee', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Une œuvre au hasard, pour le bouton « Surprends-moi ».
     */
    public function findRandom(?array $filtres = []): ?Oeuvre
    {
        $qb = $this->createQueryBuilder('o');

        if (!empty($filtres['salle'])) {
            $qb->andWhere('o.salle = :salle')->setParameter('salle', $filtres['salle']);
        }

        if (!empty($filtres['insolite'])) {
            $qb->andWhere('o.insolite = true');
        }

        return $qb->orderBy('RAND()')->setMaxResults(1)->getQuery()->getOneOrNullResult();
    }

    public function findOneBySlug(string $slug): ?Oeuvre
    {
        return $this->findOneBy(['slug' => $slug]);
    }

    /**
     * Comptages par année, pour la frise chronologique.
     *
     * @return array<int, int> année => nombre d'œuvres
     */
    public function countParAnnee(): array
    {
        $rows = $this->createQueryBuilder('o')
            ->select('o.annee AS annee, COUNT(o.id) AS total')
            ->groupBy('o.annee')
            ->orderBy('o.annee', 'ASC')
            ->getQuery()
            ->getScalarResult();

        $compteurs = [];
        foreach ($rows as $ligne) {
            $compteurs[(int) $ligne['annee']] = (int) $ligne['total'];
        }

        return $compteurs;
    }

    /**
     * La frise chronologique : toutes les œuvres, de la plus ancienne à la plus
     * récente.
     *
     * @return list<Oeuvre>
     */
    public function findFrise(?Salle $salle = null): array
    {
        $qb = $this->createQueryBuilder('o')
            ->leftJoin('o.salle', 's')->addSelect('s')
            ->orderBy('o.annee', 'ASC')
            ->addOrderBy('o.titre', 'ASC');

        if (null !== $salle) {
            $qb->andWhere('o.salle = :salle')->setParameter('salle', $salle);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Toutes les années présentes dans la collection, par ordre croissant.
     *
     * @return list<int>
     */
    public function anneesDisponibles(): array
    {
        $rows = $this->createQueryBuilder('o')
            ->select('DISTINCT o.annee AS annee')
            ->orderBy('o.annee', 'ASC')
            ->getQuery()
            ->getScalarResult();

        return array_map(static fn (array $ligne): int => (int) $ligne['annee'], $rows);
    }
}
