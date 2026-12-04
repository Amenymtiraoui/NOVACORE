<?php

namespace App\Entity;

use App\Repository\SalleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Une salle thématique du musée.
 *
 * Les six salles : santé, climat et énergie, espace, numérique et IA,
 * solidarité et société, hasards heureux.
 */
#[ORM\Entity(repositoryClass: SalleRepository::class)]
#[ORM\Table(name: 'salle')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['slug'], message: 'Cette adresse est déjà utilisée par une autre salle.')]
class Salle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 140)]
    #[Assert\NotBlank(message: 'Le nom de la salle est obligatoire.')]
    #[Assert\Length(max: 140)]
    private string $nom = '';

    /** Identifiant d'URL, généré automatiquement à partir du nom. */
    #[ORM\Column(length: 160, unique: true)]
    private string $slug = '';

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'La description de la salle est obligatoire.')]
    private string $description = '';

    /** Couleur d'ambiance de la salle, en hexadecimal (ex. #7BE3C0). */
    #[ORM\Column(length: 32)]
    #[Assert\Regex(pattern: '/^#[0-9A-Fa-f]{6}$/', message: 'La couleur doit être un code hexadécimal, par exemple #7BE3C0.')]
    private string $couleur = '#7DA9FF';

    /** Illustration de la salle (chemin relatif dans public/). */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    /** @var Collection<int, Oeuvre> */
    #[ORM\OneToMany(targetEntity: Oeuvre::class, mappedBy: 'salle', orphanRemoval: true)]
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

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): self
    {
        $this->nom = $nom ?? '';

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

    public function getCouleur(): string
    {
        return $this->couleur;
    }

    public function setCouleur(?string $couleur): self
    {
        $this->couleur = $couleur ?? '';

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): self
    {
        $this->image = $image;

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
            $oeuvre->setSalle($this);
        }

        return $this;
    }

    public function removeOeuvre(Oeuvre $oeuvre): self
    {
        if ($this->oeuvres->removeElement($oeuvre) && $oeuvre->getSalle() === $this) {
            $oeuvre->setSalle(null);
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->nom;
    }
}
