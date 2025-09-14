<?php

namespace App\Entity;

use App\Repository\PointVenteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PointVenteRepository::class)]
class PointVente
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    // #[ORM\Column]
    // private ?int $superficie = null;

    #[ORM\Column]
    private ?int $longitude = null;

    #[ORM\Column]
    private ?int $latitude = null;

    #[ORM\ManyToOne(inversedBy: 'pointVentes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?MarquePV $MarquePV = null;

    #[ORM\ManyToMany(targetEntity: Compagne::class, mappedBy: 'PointVente')]
    private Collection $compagnes;

    public function __construct()
    {
        $this->compagnes = new ArrayCollection();
    }

  

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): self
    {
        $this->adresse = $adresse;

        return $this;
    }

    // public function getSuperficie(): ?int
    // {
    //     return $this->superficie;
    // }

    // public function setSuperficie(int $superficie): self
    // {
    //     $this->superficie = $superficie;

    //     return $this;
    // }

    public function getLongitude(): ?int
    {
        return $this->longitude;
    }

    public function setLongitude(int $longitude): self
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getLatitude(): ?int
    {
        return $this->latitude;
    }

    public function setLatitude(int $latitude): self
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getMarquePV(): ?MarquePV
    {
        return $this->MarquePV;
    }

    public function setMarquePV(?MarquePV $MarquePV): self
    {
        $this->MarquePV = $MarquePV;

        return $this;
    }

    /**
     * @return Collection<int, Compagne>
     */
    public function getCompagnes(): Collection
    {
        return $this->compagnes;
    }

    public function addCompagne(Compagne $compagne): self
    {
        if (!$this->compagnes->contains($compagne)) {
            $this->compagnes->add($compagne);
            $compagne->addPointVente($this);
        }

        return $this;
    }

    public function removeCompagne(Compagne $compagne): self
    {
        if ($this->compagnes->removeElement($compagne)) {
            $compagne->removePointVente($this);
        }

        return $this;
    }

    public function __toString()
    {
        return $this->getNom();
    }


} 

