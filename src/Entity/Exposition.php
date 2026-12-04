<?php

namespace App\Entity;

use App\Enum\TypeExposition;
use App\Repository\ExpositionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Une exposition du musée.
 *
 * Une exposition permanente n'a pas de date de fin ; une exposition éphémère
 * occupe la galerie entre deux dates.
 */
#[ORM\Entity(repositoryClass: ExpositionRepository::class)]
#[ORM\Table(name: 'exposition')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['slug'], message: 'Cette adresse est déjà utilisée par une autre exposition.')]
class Exposition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank(message: 'Le titre de l’exposition est obligatoire.')]
    private string $titre = '';

    /** Identifiant d'URL, généré automatiquement à partir du titre. */
    #[ORM\Column(length: 220, unique: true)]
    private string $slug = '';

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'La description est obligatoire.')]
    private string $description = '';

    #[ORM\Column(length: 32, enumType: TypeExposition::class)]
    #[Assert\NotNull(message: 'Le type d’exposition est obligatoire.')]
    private ?TypeExposition $type = null;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Assert\NotNull(message: 'La date de début est obligatoire.')]
    private ?\DateTimeImmutable $dateDebut = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateFin = null;

    /** @var Collection<int, Oeuvre> */
    #[ORM\ManyToMany(targetEntity: Oeuvre::class, inversedBy: 'expositions')]
    #[ORM\JoinTable(name: 'exposition_oeuvre')]
    #[ORM\OrderBy(['annee' => 'ASC', 'titre' => 'ASC'])]
    private Collection $oeuvres;

    public function __construct()
    {
        $this->oeuvres = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): self
    {
        $this->titre = $titre ?? '';

        return $this;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug ?? '';

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description ?? '';

        return $this;
    }

    public function getType(): ?TypeExposition
    {
        return $this->type;
    }

    public function setType(?TypeExposition $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeImmutable
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?\DateTimeImmutable $dateDebut): self
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeImmutable
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeImmutable $dateFin): self
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    /** @return Collection<int, Oeuvre> */
    public function getOeuvres(): Collection
    {
        return $this->oeuvres;
    }

    public function addOeuvre(Oeuvre $oeuvre): self
    {
        if (!$this->oeuvres->contains($oeuvre)) {
            $this->oeuvres->add($oeuvre);
            $oeuvre->addExposition($this);
        }

        return $this;
    }

    public function removeOeuvre(Oeuvre $oeuvre): self
    {
        if ($this->oeuvres->removeElement($oeuvre)) {
            $oeuvre->removeExposition($this);
        }

        return $this;
    }

    public function estPermanente(): bool
    {
        return TypeExposition::Permanente === $this->type;
    }

    /** Vrai si l'exposition est éphémère et encore ouverte à la date donnée. */
    public function estOuverte(?\DateTimeImmutable $date = null): bool
    {
        if ($this->estPermanente()) {
            return true;
        }

        $date ??= new \DateTimeImmutable();

        if (null === $this->dateDebut || $date < $this->dateDebut) {
            return false;
        }

        return null === $this->dateFin || $date <= $this->dateFin;
    }

    public function __toString(): string
    {
        return $this->titre;
    }
}
