<?php

namespace App\Repository;

use App\Entity\Adherent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Adherent>
 */
class AdherentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Adherent::class);
    }

//    /**
//     * @return Adherent[] Returns an array of Adherent objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Adherent
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }


/**
 * Génère le prochain numéro d'adhérent pour l'année en cours.
 */
    public function genererProchainNumero(): string
    {
        $annee = (new \DateTimeImmutable())->format('Y');
        $prefixe = 'ADH-' . $annee . '-';

        // Récupérer les numéros déjà attribués cette année
        $adherents = $this->createQueryBuilder('a')
            ->select('a.numeroAdherent')
            ->where('a.numeroAdherent LIKE :prefixe')
            ->setParameter('prefixe', $prefixe . '%')
            ->getQuery()
            ->getSingleColumnResult();

        // Rechercher le plus grand numéro séquentiel
        $maximum = 0;

        foreach ($adherents as $numero) {
            if (preg_match('/^ADH-' . $annee . '-(\d+)$/', $numero, $matches)) {
                $maximum = max($maximum, (int) $matches[1]);
            }
        }

        // Construire le prochain numéro
        return $prefixe . str_pad(
            (string) ($maximum + 1),
            3,
            '0',
            STR_PAD_LEFT
        );
    }
    public function findRecents():array
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.id', 'DESC')
            ->getQuery()
            ->getResult();
    }


}
