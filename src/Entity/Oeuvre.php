<?php

namespace App\Entity;

use App\Enum\OrigineOeuvre;
use App\Enum\TypeOeuvre;
use App\Repository\OeuvreRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Une œuvre exposée au musée.
 *
 * Les œuvres de 2006 à 2026 sont des faits réels : la source est renseignée.
 * Les œuvres de 2027 à 2046 sont marquées « Imaginé » : ce sont des fictions
 * pédagogiques, et non des faits.
 */
#[ORM\Entity(repositoryClass: OeuvreRepository::class)]
#[ORM\Table(name: 'oeuvre')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'idx_oeuvre_annee', columns: ['annee'])]
#[ORM\Index(name: 'idx_oeuvre_type', columns: ['type'])]
#[UniqueEntity(fields: ['slug'], message: 'Cette adresse est déjà utilisée par une autre œuvre.')]
class Oeuvre
{
    /** Année de bascule entre le réel et l'imaginé. */
    public const ANNEE_PRESENT = 2026;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(max: 200)]
    private string $titre = '';

    /** Identifiant d'URL, généré automatiquement à partir du titre. */
    #[ORM\Column(length: 220, unique: true)]
    private string $slug = '';

    #[ORM\Column]
    #[Assert\Range(min: 2006, max: 2046, minMessage: 'L’année doit être comprise entre 2006 et 2046.')]
    #[Assert\NotNull(message: 'L’année est obligatoire.')]
    private ?int $annee = null;

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'Le résumé est obligatoire.')]
    private string $resume = '';

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'L’histoire de l’œuvre est obligatoire.')]
    private string $histoire = '';

    /** Auteur, équipe ou collectif à l’origine de la réussite. */
    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'L’auteur est obligatoire.')]
    private string $auteur = '';

    #[ORM\Column(length: 32, enumType: TypeOeuvre::class)]
    #[Assert\NotNull(message: 'Le type est obligatoire.')]
    private ?TypeOeuvre $type = null;

    #[ORM\Column(length: 32, enumType: OrigineOeuvre::class)]
    #[Assert\NotNull(message: 'L’origine est obligatoire.')]
    private ?OrigineOeuvre $origine = null;

    /** Illustration de l'œuvre (chemin relatif dans public/). */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    /** Mention de crédit de l'illustration (auteur, licence). */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $creditImage = null;

    /** Texte alternatif décrivant l'image, lu par les lecteurs d'écran. */
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le texte alternatif est obligatoire.')]
    private string $texteAlternatif = '';

    /** Source de l'œuvre (obligatoire pour les faits réels de 2006 à 2026). */
    #[ORM\Column(length: 500, nullable: true)]
    private ?string $source = null;

    /** Vrai si l'œuvre est une fiction : elle sera marquée « Imaginé ». */
    #[ORM\Column]
    private bool $imagine = false;

    /** Vrai si l'œuvre fait partie de la collection insolite. */
    #[ORM\Column]
    private bool $insolite = false;

    /** Section « Et vous ? » : une action concrète pour construire cet avenir. */
    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'L’action proposée est obligatoire.')]
    private string $actionProposee = '';

    #[ORM\ManyToOne(targetEntity: Salle::class, inversedBy: 'oeuvres')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Chaque œuvre doit être rattachée à une salle.')]
    private ?Salle $salle = null;

    /** @var Collection<int, Exposition> */
    #[ORM\ManyToMany(targetEntity: Exposition::class, mappedBy: 'oeuvres')]
    private Collection $expositions;

    /** @var Collection<int, EtapeVisite> */
    #[ORM\OneToMany(targetEntity: EtapeVisite::class, mappedBy: 'oeuvre', cascade: ['remove'], orphanRemoval: true)]
    private Collection $etapesVisite;

    /** @var Collection<int, Temoignage> */
    #[ORM\OneToMany(targetEntity: Temoignage::class, mappedBy: 'oeuvre', cascade: ['remove'], orphanRemoval: true)]
    private Collection $temoignages;

    public function __construct()
    {
        $this->expositions = new ArrayCollection();
        $this->etapesVisite = new ArrayCollection();
        $this->temoignages = new ArrayCollection();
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

    public function getAnnee(): ?int
    {
        return $this->annee;
    }

    public function setAnnee(?int $annee): self
    {
        $this->annee = $annee;

        return $this;
    }

    public function getResume(): string
    {
        return $this->resume;
    }

    public function setResume(?string $resume): self
    {
        $this->resume = $resume ?? '';

        return $this;
    }

    public function getHistoire(): string
    {
        return $this->histoire;
    }

    public function setHistoire(?string $histoire): self
    {
        $this->histoire = $histoire ?? '';

        return $this;
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }

    public function setAuteur(?string $auteur): self
    {
        $this->auteur = $auteur ?? '';

        return $this;
    }

    public function getType(): ?TypeOeuvre
    {
        return $this->type;
    }

    public function setType(?TypeOeuvre $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getOrigine(): ?OrigineOeuvre
    {
        return $this->origine;
    }

    public function setOrigine(?OrigineOeuvre $origine): self
    {
        $this->origine = $origine;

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

    public function getCreditImage(): ?string
    {
        return $this->creditImage;
    }

    public function setCreditImage(?string $creditImage): self
    {
        $this->creditImage = $creditImage;

        return $this;
    }

    public function getTexteAlternatif(): string
    {
        return $this->texteAlternatif;
    }

    public function setTexteAlternatif(?string $texteAlternatif): self
    {
        $this->texteAlternatif = $texteAlternatif ?? '';

        return $this;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): self
    {
        $this->source = $source;

        return $this;
    }

    public function isImagine(): bool
    {
        return $this->imagine;
    }

    public function setImagine(bool $imagine): self
    {
        $this->imagine = $imagine;

        return $this;
    }

    public function isInsolite(): bool
    {
        return $this->insolite;
    }

    public function setInsolite(bool $insolite): self
    {
        $this->insolite = $insolite;

        return $this;
    }

    public function getActionProposee(): string
    {
        return $this->actionProposee;
    }

    public function setActionProposee(?string $actionProposee): self
    {
        $this->actionProposee = $actionProposee ?? '';

        return $this;
    }

    public function getSalle(): ?Salle
    {
        return $this->salle;
    }

    public function setSalle(?Salle $salle): self
    {
        $this->salle = $salle;

        return $this;
    }

    /** @return Collection<int, Exposition> */
    public function getExpositions(): Collection
    {
        return $this->expositions;
    }

    public function addExposition(Exposition $exposition): self
    {
        if (!$this->expositions->contains($exposition)) {
            $this->expositions->add($exposition);
        }

        return $this;
    }

    public function removeExposition(Exposition $exposition): self
    {
        $this->expositions->removeElement($exposition);

        return $this;
    }

    /** @return Collection<int, EtapeVisite> */
    public function getEtapesVisite(): Collection
    {
        return $this->etapesVisite;
    }

    /** @return Collection<int, Temoignage> */
    public function getTemoignages(): Collection
    {
        return $this->temoignages;
    }

    /** Vrai si l'œuvre appartient au futur : elle est donc marquée « Imaginé ». */
    public function estFuture(): bool
    {
        return null !== $this->annee && $this->annee > self::ANNEE_PRESENT;
    }

    /** Vrai si l'œuvre est un fait réel (2006-2026) : elle doit avoir une source. */
    public function estReelle(): bool
    {
        return !$this->estFuture();
    }

    public function __toString(): string
    {
        return $this->titre;
    }
}
