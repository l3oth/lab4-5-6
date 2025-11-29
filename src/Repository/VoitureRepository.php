<?php

namespace App\Repository;

use App\Entity\Voiture;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Voiture>
 */
class VoitureRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Voiture::class);
    }

    //    /**
    //     * @return Voiture[] Returns an array of Voiture objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('v')
    //            ->andWhere('v.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('v.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Voiture
    //    {
    //        return $this->createQueryBuilder('v')
    //            ->andWhere('v.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function searchVoiture(?string $serie = null, ?float $prixMax = null): array
    {
        $qb = $this->createQueryBuilder('v');

        if ($serie) {
            $qb->andWhere('v.serie LIKE :serie')->setParameter('serie', '%'.$serie.'%');
        }

        if ($prixMax !== null) {
            $qb->andWhere('v.prixJour <= :prixMax')->setParameter('prixMax', $prixMax);
        }

        return $qb->orderBy('v.serie', 'ASC')->getQuery()->getResult();
    }

    public function findByModele(int $modeleId): array
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.modele = :m')
            ->setParameter('m', $modeleId)
            ->getQuery()
            ->getResult();
    }
}
