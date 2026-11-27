<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\AdherentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdherentRepository::class)]
#[UniqueEntity(
    fields: ['email'],
    message: 'Cette adresse e-mail est déjà utilisée par Un adhérent.'
    )]
#[UniqueEntity(
    fields: ['numeroAdherent'],
    message: 'Ce numéro d\'adherent existe déjà.'
)]
class Adherent
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    #[Assert\NotBlank(message: "Le numéro d'adhérent est obligatoire.")]
    #[Assert\Length(
        max: 30,
        maxMessage: "Le numéro d'adhérent ne peut pas dépasser {{ limite}} caractères."
    )]
     private ?string $numeroAdherent = null;

     #[Assert\NotBlank(message:'Le nom est obligatoire.')]
    #[ORM\Column(length: 100)]
    private ?string $nom = null;
    #[Assert\NotBlank(message:'Le prénom est obligatoire.')]
    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank(message: "L'adresse email est obligatoire.")]
    #[Assert\Email(message: 'Veuillez saisir une adresse e-mail valide.')]
    private ?string $email = null;

    #[Assert\NotBlank(message:'La date de naissance est obligatoire.')]
    #[Assert\LessThan(
        value:'today',
        message: "La date de naissance doit être antérieur à aujourd'hui."
    )]
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateNaissance = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Regex(
        pattern: '/^(?:(?:\+33|0033|0)[1-9](?:[ .-]?\d{2}){4})?$/',
        message: 'Veuillez saisir un numéro téléphone valide.'
    )]
    private ?string $telephone = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\Length(
        max: 100,
        maxMessage: "L'adreese ne peut pas dépasser {{ limite }} caractères."
    )]
    private ?string $adresse = null;

    #[Assert\NotBlank(message:'Le code postal est obligatoire.')]
    #[Assert\Regex(
        pattern : '/^\d{5}$/',
        message:'Le code postal doit contenir exactement 5 chiffres'
    )]
    private ?string $codePostal = null;

    #[Assert\NotBlank(message:'La ville est obligatoire.')]
    #[ORM\Column(length: 100)]
    private ?string $ville = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Le statutb est obligatoire')]
    #[Assert\Choice(
        choices: ['actif','suspendu','inactif'],
        message: 'Veuillez sélectionner un statut valide.'
    )]
    private ?string $statut = null;

    #[ORM\OneToOne(inversedBy: 'adherent', cascade: ['persist'])]
    #[ORM\JoinColumn(nullable:true)]
    private ?Utilisateur $utilisateur = null;

    /**
     * @var Collection<int, Beneficiaire>
     */
    #[ORM\OneToMany(
        targetEntity: Beneficiaire::class,
        mappedBy: 'adherent',
        cascade: ['persist']
        )]
    private Collection $beneficiaires;

    /**
     * @var Collection<int, Contrat>
     */
    #[ORM\OneToMany(targetEntity: Contrat::class, mappedBy: 'adherent')]
    private Collection $contrats;

    public function __construct()
    {
        $this->beneficiaires = new ArrayCollection();
        $this->contrats = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroAdherent(): ?string
    {
        return $this->numeroAdherent;
    }

    public function setNumeroAdherent(string $numeroAdherent): static
    {
        $this->numeroAdherent = $numeroAdherent;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function setEmail(string $email):static
    {
        $this->email = $email;
        return $this;
    }
    public function getDateNaissance(): ?\DateTimeImmutable
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(\DateTimeImmutable $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(string $codePostal): static
    {
        $this->codePostal = $codePostal;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        if($this->utilisateur === $utilisateur) {
            return $this;
        }

        $ancienUtilisateur = $this->utilisateur;
        $this->utilisateur = $utilisateur;

        if (
            $ancienUtilisateur !== null
             && $ancienUtilisateur->getAdherent()=== $this

        ){
            $ancienUtilisateur->setAdherent(null);
        }
        if(
             $utilisateur !== null
            && $utilisateur->getAdherent() !== $this
        ){
            $utilisateur->setAdherent($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Beneficiaire>
     */
    public function getBeneficiaires(): Collection
    {
        return $this->beneficiaires;
    }

    public function addBeneficiaire(Beneficiaire $beneficiaire): static
    {
        if (!$this->beneficiaires->contains($beneficiaire)) {
            $this->beneficiaires->add($beneficiaire);
            $beneficiaire->setAdherent($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Contrat>
     */
    public function getContrats(): Collection
    {
        return $this->contrats;
    }

    public function addContrat(Contrat $contrat): static
    {
        if (!$this->contrats->contains($contrat)) {
            $this->contrats->add($contrat);
            $contrat->setAdherent($this);
        }

        return $this;
    }

    public function removeContrat(Contrat $contrat): static
    {
        if ($this->contrats->removeElement($contrat)) {
            // set the owning side to null (unless already changed)
            if ($contrat->getAdherent() === $this) {
                $contrat->setAdherent(null);
            }
        }

        return $this;
    }



}
