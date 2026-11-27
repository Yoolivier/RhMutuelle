<?php

namespace App\Repository;

use Doctrine\ODM\MongoDB\Repository\DocumentRepository;

class HistoriqueEvenementRepository extends DocumentRepository
{
    /**
     * Compte les événements par mois.
     */
    public function compterEvenementsParMois(
        \DateTimeImmutable $dateDebut,
        \DateTimeImmutable $dateFin
    ): array {
        $collection = $this->getDocumentManager()
            ->getDocumentCollection($this->getClassName());

        $pipeline = [
            [
                '$match' => [
                    'dateEvenement' => [
                        '$gte' => $dateDebut,
                        '$lt' => $dateFin,
                    ],
                ],
            ],
            [
                '$group' => [
                    '_id' => [
                        '$dateToString' => [
                            'format' => '%Y-%m',
                            'date' => '$dateEvenement',
                            'timezone' => 'Europe/Paris',
                        ],
                    ],
                    'total' => ['$sum' => 1],
                ],
            ],
            [
                '$sort' => ['_id' => 1],
            ],
        ];

        $resultats = [];

        foreach ($collection->aggregate($pipeline) as $document) {
            $ligne = (array) $document;

            $date = \DateTimeImmutable::createFromFormat(
                '!Y-m',
                (string) $ligne['_id']
            );

            $resultats[] = [
                'label' => $date ? $date->format('m/Y') : $ligne['_id'],
                'total' => $ligne['total'],
            ];
        }

        return $resultats;
    }

    /**
     * Répartit les événements par type.
     */
    public function repartirEvenementsParType(
        \DateTimeImmutable $dateDebut,
        \DateTimeImmutable $dateFin
    ): array {
        $collection = $this->getDocumentManager()
            ->getDocumentCollection($this->getClassName());

        $pipeline = [
            [
                '$match' => [
                    'dateEvenement' => [
                        '$gte' => $dateDebut,
                        '$lt' => $dateFin,
                    ],
                ],
            ],
            [
                '$group' => [
                    '_id' => '$typeEvenement',
                    'total' => ['$sum' => 1],
                ],
            ],
            [
                '$sort' => ['total' => -1],
            ],
        ];

        $resultats = [];

        foreach ($collection->aggregate($pipeline) as $document) {
            $ligne = (array) $document;

            $resultats[] = [
                'label' => (string) $ligne['_id'],
                'total' => $ligne['total'],
            ];
        }

        return $resultats;
    }
}
