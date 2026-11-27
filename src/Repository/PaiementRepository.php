<?php

namespace App\Repository;

use App\Entity\Cotisation;
use App\Entity\Paiement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Paiement>
 */
class PaiementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Paiement::class);
    }

    /**
     * Récupère les paiements d'une cotisation.
     *
     * @return Paiement[]
     */
    public function findByCotisation(Cotisation $cotisation): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.cotisation = :cotisation')
            ->setParameter('cotisation', $cotisation)
            ->orderBy('p.datePaiement', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Calcule le total des paiements d'une cotisation.
     */
    public function calculerTotalPaye(Cotisation $cotisation): string
    {
        $total = $this->createQueryBuilder('p')
            ->select('COALESCE(SUM(p.montant), 0)')
            ->andWhere('p.cotisation = :cotisation')
            ->setParameter('cotisation', $cotisation)
            ->getQuery()
            ->getSingleScalarResult();

        return number_format((float) $total, 2, '.', '');
    }
}
