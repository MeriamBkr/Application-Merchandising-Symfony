<?php

namespace App\Entity;

use App\Repository\AppartenanceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AppartenanceRepository::class)]
class Appartenance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\ManyToOne(inversedBy: 'appartenances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $User = null;

    #[ORM\ManyToOne(inversedBy: 'appartenances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?GroupeMerchandiser $GroupeMerchandiser = null;

    //  public function __construct(){
    //     $this->User = new ArrayCollection();
    //  }
    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeInterface $dateDebut): self
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTimeInterface $dateFin): self
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->User;
    }

    public function setUser(?User $User): self
    {
        $this->User = $User;

        return $this;
    }

    public function getGroupeMerchandiser(): ?GroupeMerchandiser
    {
        return $this->GroupeMerchandiser;
    }

    public function setGroupeMerchandiser(?GroupeMerchandiser $GroupeMerchandiser): self
    {
        $this->GroupeMerchandiser = $GroupeMerchandiser;

        return $this;
    }
}
