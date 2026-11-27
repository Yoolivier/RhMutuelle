<?php

namespace App\Document;

use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;
use App\Repository\HistoriqueEvenementRepository;
#[ODM\Document(collection: 'historique_evenement', repositoryClass: HistoriqueEvenementRepository::class)]
class HistoriqueEvenement
{
    #[ODM\Id]
    private ?string $id = null;

    #[ODM\Field(type: 'string', nullable: true)]
    private ?string $utilisateurId = null;

    #[ODM\Field(type: 'string')]
    private string $typeEvenement;

    #[ODM\Field(type: 'string')]
    private string $description;

    #[ODM\Field(type: 'date_immutable')]
    private \DateTimeImmutable $dateEvenement;

    #[ODM\Field(type: 'hash')]
    private array $donnees = [];

    public function __construct(
        string $typeEvenement,
        string $description,
        ?string $utilisateurId = null,
        array $donnees = []
    ) {
        $this->typeEvenement = $typeEvenement;
        $this->description = $description;
        $this->utilisateurId = $utilisateurId;
        $this->donnees = $donnees;
        $this->dateEvenement = new \DateTimeImmutable();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getUtilisateurId(): ?string
    {
        return $this->utilisateurId;
    }

    public function getTypeEvenement(): string
    {
        return $this->typeEvenement;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getDateEvenement(): \DateTimeImmutable
    {
        return $this->dateEvenement;
    }

    public function getDonnees(): array
    {
        return $this->donnees;
    }
}
