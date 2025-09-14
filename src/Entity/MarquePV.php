<?php

namespace App\Entity;

use App\Repository\MarquePVRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MarquePVRepository::class)]
class MarquePV
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\OneToMany(mappedBy: 'MarquePV', targetEntity: PointVente::class)]
    private Collection $pointVentes;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    public function __construct()
    {
        $this->pointVentes = new ArrayCollection();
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

    /**
     * @return Collection<int, PointVente>
     */
    public function getPointVentes(): Collection
    {
        return $this->pointVentes;
    }

    public function addPointVente(PointVente $pointVente): self
    {
        if (!$this->pointVentes->contains($pointVente)) {
            $this->pointVentes->add($pointVente);
            $pointVente->setMarquePV($this);
        }

        return $this;
    }

    public function removePointVente(PointVente $pointVente): self
    {
        if ($this->pointVentes->removeElement($pointVente)) {
            // set the owning side to null (unless already changed)
            if ($pointVente->getMarquePV() === $this) {
                $pointVente->setMarquePV(null);
            }
        }

        return $this;
    }

    public function __toString()
    {
        return $this->getNom();
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): self
    {
        $this->photo = $photo;

        return $this;
    }
}
