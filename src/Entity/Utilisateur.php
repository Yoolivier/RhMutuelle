<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'Cette adresse e-mail est déjà utilisée.')]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    private ?string $prenom = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank(message: 'L’adresse e-mail est obligatoire.')]
    #[Assert\Email(message: 'Veuillez saisir une adresse e-mail valide.')]
    private ?string $email = null;


    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column]
    private array $roles = ['ROLE_USER'];

    #[ORM\Column]
    private bool $actif = true;
    #[ORM\Column(nullable:true)]
    private ?\DateTimeImmutable $derniereActivite = null;

    #[ORM\Column]
    private \DateTimeImmutable $dateCreation;

    #[ORM\OneToOne(mappedBy: 'utilisateur', cascade: ['persist'])]
    private ?Adherent $adherent = null;

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $jetonActivation = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $expirationJeton = null;

    public function __construct()
    {
        // Initialisation automatique de la date de création.
        $this->dateCreation = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = trim($nom);

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = trim($prenom);

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        // Normalisation de l'adresse e-mail.
        $this->email = mb_strtolower(trim($email));

        return $this;
    }

    public function getUserIdentifier(): string
    {
        return $this->email ?? '';
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getRoles(): array
    {
        // Chaque utilisateur possède au minimum ROLE_USER.
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';


        return array_values(array_unique($roles));
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function isActif(): bool
    {
        return $this->actif;
    }

    public function setActif(bool $actif): static
    {
        $this->actif = $actif;

        return $this;
    }

    public function getDateCreation(): \DateTimeImmutable
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeImmutable $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    public function eraseCredentials(): void
    {
        // Aucun champ temporaire sensible à effacer pour le moment.
    }

    public function getAdherent(): ?Adherent
    {
        return $this->adherent;
    }

    public function setAdherent(?Adherent $adherent): static
    {
        // unset the owning side of the relation if necessary
        if ($adherent === null && $this->adherent !== null) {
            $this->adherent->setUtilisateur(null);
        }

        // set the owning side of the relation if necessary
        if ($adherent !== null && $adherent->getUtilisateur() !== $this) {
            $adherent->setUtilisateur($this);
        }

        $this->adherent = $adherent;

        return $this;
    }
    public function getJetonActivation(): ?string
    {
        return $this->jetonActivation;

    }
    public function setJetonActivation(?string $jetonActivation): static
    {
        $this->jetonActivation = $jetonActivation;

        return $this;
    }

    public function getExpirationJeton(): ?\DateTimeImmutable
    {
        return $this->expirationJeton;
    }
    public function setExpirationJeton(?\DateTimeImmutable $expirationJeton): static
    {
        $this->expirationJeton = $expirationJeton;

        return $this;

    }
   public function getDerniereActivite() :?\DateTimeImmutable
    {
        return $this->derniereActivite;
    }
   public function setDerniereActivite(?\DateTimeImmutable $derniereActivite) : static
    {
        $this->derniereActivite = $derniereActivite;
        return $this;
    }
}
