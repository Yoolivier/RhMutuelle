<?php

namespace App\Repository;

use App\Entity\Cotisation;
use App\Entity\Contrat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Cotisation>
 */
class CotisationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cotisation::class);
    }

    /**
     * Recherche une cotisation pour un contrat et une période donnés.
     */
    public function findByContratEtPeriode(
        Contrat $contrat,
        \DateTimeImmutable $periode
    ): ?Cotisation {
        return $this->createQueryBuilder('c')
            ->andWhere('c.contrat = :contrat')
            ->andWhere('c.periode = :periode')
            ->setParameter('contrat', $contrat)
            ->setParameter('periode', $periode)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Récupère les cotisations d'un contrat.
     *
     * @return Cotisation[]
     */
    public function findByContrat(Contrat $contrat): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.contrat = :contrat')
            ->setParameter('contrat', $contrat)
            ->orderBy('c.periode', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les cotisations en retard de paiement.
     *
     * @return Cotisation[]
     */
    public function findEnRetard(): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.dateEcheance < :aujourdHui')
            ->andWhere('c.statut IN (:statuts)')
            ->andWhere('c.montantPaye < c.montantDu')
            ->setParameter('aujourdHui', new \DateTimeImmutable('today'))
            ->setParameter('statuts', ['en_attente','partiellement_payee'])
            ->orderBy('c.dateEcheance', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les cotisations d'une période donnée.
     *
     * @return Cotisation[]
     */
    public function findByPeriode(\DateTimeImmutable $periode): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.periode = :periode')
            ->setParameter('periode', $periode)
            ->orderBy('c.dateEcheance', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
