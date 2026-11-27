<?php

namespace App\Service;

// Importation du document qui représente un événement dans MongoDB.
use App\Document\HistoriqueEvenement;

// Importation du gestionnaire Doctrine ODM permettant de communiquer
// avec MongoDB (enregistrer, modifier, supprimer et rechercher des documents).
use Doctrine\ODM\MongoDB\DocumentManager;

/**
 * Service chargé de centraliser l'enregistrement
 * des événements dans la base de données MongoDB.
 */
class HistoriqueEvenementService
{
    /**
     * Constructeur du service.
     *
     * Symfony injecte automatiquement le DocumentManager
     * grâce au mécanisme d'injection de dépendances (autowiring).
     *
     * La propriété privée permet de réutiliser ce gestionnaire
     * dans les différentes méthodes de la classe.
     */
    public function __construct(
        private DocumentManager $documentManager
    ) {
    }

    /**
     * Enregistre un nouvel événement dans MongoDB.
     *
     * @param string      $typeEvenement Type de l'événement (connexion, création, modification, etc.).
     * @param string      $description   Description de l'action réalisée.
     * @param string|null $utilisateurId Identifiant de l'utilisateur concerné, si disponible.
     * @param array       $donnees       Informations complémentaires associées à l'événement.
     *
     * @return void
     */
    public function enregistrer(
        string $typeEvenement,
        string $description,
        ?string $utilisateurId = null,
        array $donnees = []
    ): void {

    // Création d'un nouvel objet représentant l'événement à enregistrer.
        $evenement = new HistoriqueEvenement(
            $typeEvenement,
            $description,
            $utilisateurId,
            $donnees
        );

        // Préparation de l'enregistrement du document dans MongoDB.
        $this->documentManager->persist($evenement);

        // Exécution réelle de l'enregistrement dans la base MongoDB.
        $this->documentManager->flush();
    }
}
