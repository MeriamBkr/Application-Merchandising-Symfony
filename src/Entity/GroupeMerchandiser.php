<?php

namespace App\Entity;

use App\Repository\GroupeMerchandiserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GroupeMerchandiserRepository::class)]
class GroupeMerchandiser
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\OneToMany(mappedBy: 'GroupeMerchandiser', targetEntity: Appartenance::class)]
    private Collection $appartenances;

    #[ORM\OneToMany(mappedBy: 'GroupeMerchandiser', targetEntity: Compagne::class)]
    private Collection $compagnes;

    public function __construct()
    {
        $this->appartenances = new ArrayCollection();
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

    /**
     * @return Collection<int, Appartenance>
     */
    public function getAppartenances(): Collection
    {
        return $this->appartenances;
    }

    public function addAppartenance(Appartenance $appartenance): self
    {
        if (!$this->appartenances->contains($appartenance)) {
            $this->appartenances->add($appartenance);
            $appartenance->setGroupeMerchandiser($this);
        }

        return $this;
    }

    public function removeAppartenance(Appartenance $appartenance): self
    {
        if ($this->appartenances->removeElement($appartenance)) {
            // set the owning side to null (unless already changed)
            if ($appartenance->getGroupeMerchandiser() === $this) {
                $appartenance->setGroupeMerchandiser(null);
            }
        }

        return $this;
    }

    public function __toString()
    {
        return $this->getNom();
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
            $compagne->setGroupeMerchandiser($this);
        }

        return $this;
    }

    public function removeCompagne(Compagne $compagne): self
    {
        if ($this->compagnes->removeElement($compagne)) {
            // set the owning side to null (unless already changed)
            if ($compagne->getGroupeMerchandiser() === $this) {
                $compagne->setGroupeMerchandiser(null);
            }
        }

        return $this;
    }
}
