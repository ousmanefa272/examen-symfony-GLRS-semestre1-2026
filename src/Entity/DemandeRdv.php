<?php

namespace App\Entity;

use App\Repository\DemandeRdvRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Patient;
use App\Enum\Specialite;
use App\Enum\Prestation;
use App\Enum\StatutDemande;
use DateTimeInterface;

#[ORM\Entity(repositoryClass: DemandeRdvRepository::class)]
class DemandeRdv
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class, inversedBy: 'demandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Patient $patient = null;

    #[ORM\Column(enumType: Specialite::class)]
    private ?Specialite $specialite = null;

    #[ORM\Column(enumType: Prestation::class)]
    private ?Prestation $prestation = null;

    #[ORM\Column(type: 'datetime')]
    private ?DateTimeInterface $dateHeure = null;

    #[ORM\Column(enumType: StatutDemande::class)]
    private ?StatutDemande $statut = StatutDemande::EN_ATTENTE;

    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): self
    {
        $this->patient = $patient;
        return $this;
    }

    public function getSpecialite(): ?Specialite
    {
        return $this->specialite;
    }

    public function setSpecialite(Specialite $specialite): self
    {
        $this->specialite = $specialite;
        return $this;
    }

    public function getPrestation(): ?Prestation
    {
        return $this->prestation;
    }

    public function setPrestation(Prestation $prestation): self
    {
        $this->prestation = $prestation;
        return $this;
    }

    public function getDateHeure(): ?DateTimeInterface
    {
        return $this->dateHeure;
    }

    public function setDateHeure(DateTimeInterface $dateHeure): self
    {
        $this->dateHeure = $dateHeure;
        return $this;
    }

    public function getStatut(): ?StatutDemande
    {
        return $this->statut;
    }

    public function setStatut(StatutDemande $statut): self
    {
        $this->statut = $statut;
        return $this;
    }
}
