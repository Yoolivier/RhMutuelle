<?php

namespace App\Repository;

use App\Entity\Contrat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Contrat>
 */
class ContratRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contrat::class);
    }

//    /**
//     * @return Contrat[] Returns an array of Contrat objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Contrat
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
        /**
         * Récupère les contrats actifs couvrant une période donnée.
         *
         * @return Contrat[]
         */
        public function findContratsActifs(
            \DateTimeImmutable $debutPeriode,
            \DateTimeImmutable $finPeriode
        ): array {
            return $this->createQueryBuilder('c')
                ->andWhere('c.statut = :statut')
                ->andWhere('c.dateDebut <= :finPeriode')
                ->andWhere('(c.dateFin IS NULL OR c.dateFin >= :debutPeriode)')
                ->setParameter('statut', 'actif')
                ->setParameter('debutPeriode', $debutPeriode)
                ->setParameter('finPeriode', $finPeriode)
                ->orderBy('c.id', 'ASC')
                ->getQuery()
                ->getResult();
        }
}
