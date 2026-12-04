<?php

namespace App\Entity;

use App\Repository\VisiteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Une visite guidée du musée, composée d'étapes ordonnées.
 */
#[ORM\Entity(repositoryClass: VisiteRepository::class)]
#[ORM\Table(name: 'visite')]
#[UniqueEntity(fields: ['slug'])]
class Visite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank(message: 'Le titre de la visite est obligatoire.')]
    private string $titre = '';

    /** Identifiant d'URL : déduit du titre, modifiable dans l'administration. */
    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank(message: 'L’identifiant de la visite est obligatoire.')]
    #[Assert\Length(max: 255)]
    private string $slug = '';

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'La description de la visite est obligatoire.')]
    private string $description = '';

    /** Durée indicative de la visite, en minutes. */
    #[ORM\Column]
    #[Assert\Positive(message: 'La durée doit être supérieure à zéro.')]
    #[Assert\NotNull(message: 'La durée est obligatoire.')]
    private ?int $duree = null;

    /** @var Collection<int, EtapeVisite> */
    #[ORM\OneToMany(targetEntity: EtapeVisite::class, mappedBy: 'visite', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $etapes;

    public function __construct()
    {
        $this->etapes = new ArrayCollection();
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

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(?int $duree): self
    {
        $this->duree = $duree;

        return $this;
    }

    /** @return Collection<int, EtapeVisite> */
    public function getEtapes(): Collection
    {
        return $this->etapes;
    }

    public function addEtapeEtape(EtapeVisite $etape): self
    {
        if (!$this->etapes->contains($etape)) {
            $this->etapes->add($etape);
            $etape->setVisite($this);
        }

        return $this;
    }

    public function removeEtapeEtape(EtapeVisite $etape): self
    {
        if ($this->etapes->removeElement($etape) && $etape->getVisite() === $this) {
            $etape->setVisite(null);
        }

        return $this;
    }

    /** Nombre d'étapes de la visite. */
    public function getNombreEtapes(): int
    {
        return $this->etapes->count();
    }

    public function __toString(): string
    {
        return $this->titre;
    }
}
