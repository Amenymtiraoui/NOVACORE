<?php

namespace App\Entity;

use App\Repository\TemoignageRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Un témoignage de visiteur dans le livre d'or.
 *
 * Les témoignages sont soumis à modération : ils ne sont visibles qu'une fois
 * validés par un administrateur.
 */
#[ORM\Entity(repositoryClass: TemoignageRepository::class)]
#[ORM\Table(name: 'temoignage')]
#[ORM\Index(name: 'idx_temoignage_valide', columns: ['valide'])]
class Temoignage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Un pseudo est obligatoire.')]
    #[Assert\Length(min: 2, max: 80, minMessage: 'Le pseudo doit contenir au moins 2 caractères.')]
    private string $pseudo = '';

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'Le message est obligatoire.')]
    #[Assert\Length(max: 2000, maxMessage: 'Le message ne peut pas dépasser 2000 caractères.')]
    private string $message = '';

    #[ORM\Column(type: 'datetime_immutable')]
    #[Assert\NotNull(message: 'La date est obligatoire.')]
    private ?\DateTimeImmutable $date = null;

    /** Vrai une fois le témoignage validé par la modération. */
    #[ORM\Column]
    private bool $valide = false;

    #[ORM\ManyToOne(targetEntity: Oeuvre::class, inversedBy: 'temoignages')]    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Oeuvre $oeuvre = null;

    public function __construct()
    {
        // Un témoignage est daté dès sa création. Le formulaire peut ainsi
        // être validé même si le visiteur ne renseigne pas la date : c'est le
        // musée qui horodate, jamais le visiteur.
        $this->date = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPseudo(): string
    {
        return $this->pseudo;
    }

    public function setPseudo(?string $pseudo): self
    {
        $this->pseudo = $pseudo ?? '';

        return $this;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(?string $message): self
    {
        $this->message = $message ?? '';

        return $this;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(?\DateTimeImmutable $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function isValide(): bool
    {
        return $this->valide;
    }

    public function setValide(bool $valide): self
    {
        $this->valide = $valide;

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

    public function __toString(): string
    {
        return $this->pseudo;
    }
}
