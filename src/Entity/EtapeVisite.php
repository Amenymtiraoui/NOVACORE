<?php

namespace App\Entity;

use App\Repository\EtapeVisiteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Une étape d'une visite guidée : une œuvre à voir, avec le texte du guide.
 */
#[ORM\Entity(repositoryClass: EtapeVisiteRepository::class)]
#[ORM\Table(name: 'etape_visite')]
#[ORM\UniqueConstraint(name: 'uniq_visite_position', columns: ['visite_id', 'position'])]
class EtapeVisite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Visite::class, inversedBy: 'etapes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Chaque étape doit appartenir à une visite.')]
    private ?Visite $visite = null;

    #[ORM\ManyToOne(targetEntity: Oeuvre::class, inversedBy: 'etapesVisite')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Chaque étape doit pointer vers une œuvre.')]
    private ?Oeuvre $oeuvre = null;

    /** Ordre de l'étape dans la visite, à partir de 1. */
    #[ORM\Column]
    #[Assert\Positive(message: 'La position doit être supérieure à zéro.')]
    #[Assert\NotNull(message: 'La position est obligatoire.')]
    private ?int $position = null;

    /** Texte lu par le guide à cette étape. */
    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'Le texte du guide est obligatoire.')]
    private string $texteGuide = '';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVisite(): ?Visite
    {
        return $this->visite;
    }

    public function setVisite(?Visite $visite): self
    {
        $this->visite = $visite;

        return $this;
    }

    public function getOeuvre(): ?Oeuvre
    {
        return $this->oeuvre;
    }

    public function setOeuvre(?Oeuvre $oeuvre): self
    {
        $this->oeuvre = $oeuvre;

        return $this;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(?int $position): self
    {
        $this->position = $position;

        return $this;
    }

    public function getTexteGuide(): string
    {
        return $this->texteGuide;
    }

    public function setTexteGuide(?string $texteGuide): self
    {
        $this->texteGuide = $texteGuide ?? '';

        return $this;
    }
}
