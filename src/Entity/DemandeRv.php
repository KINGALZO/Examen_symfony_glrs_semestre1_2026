<?php

namespace App\Entity;

use App\Enum\StatutDemande;
use App\Enum\TypePrestation;
use App\Enum\TypeRv;
use App\Enum\Specialite;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'demande_rv')]
class DemandeRv
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Patient $patient;

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $date;

    #[ORM\Column(type: 'string', length: 50)]
    private string $typeRv;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $typePrestation = null;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $specialite = null;

    #[ORM\Column(type: 'string', length: 50)]
    private string $statut;

    public function __construct()
    {
        $this->statut = StatutDemande::PENDING->value;
        $this->date = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPatient(): Patient
    {
        return $this->patient;
    }

    public function setPatient(Patient $patient): self
    {
        $this->patient = $patient;

        return $this;
    }

    public function getDate(): \DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(\DateTimeInterface $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function getTypeRv(): TypeRv
    {
        return TypeRv::from($this->typeRv);
    }

    public function setTypeRv(TypeRv $typeRv): self
    {
        $this->typeRv = $typeRv->value;

        return $this;
    }

    public function getTypePrestation(): ?TypePrestation
    {
        return $this->typePrestation ? TypePrestation::from($this->typePrestation) : null;
    }

    public function setTypePrestation(?TypePrestation $typePrestation): self
    {
        $this->typePrestation = $typePrestation?->value;

        return $this;
    }

    public function getSpecialite(): ?Specialite
    {
        return $this->specialite ? Specialite::from($this->specialite) : null;
    }

    public function setSpecialite(?Specialite $specialite): self
    {
        $this->specialite = $specialite?->value;

        return $this;
    }

    public function getStatut(): StatutDemande
    {
        return StatutDemande::from($this->statut);
    }

    public function setStatut(StatutDemande $statut): self
    {
        $this->statut = $statut->value;

        return $this;
    }
}
