<?php

namespace App\Entity;

use App\Repository\CompagneRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CompagneRepository::class)]
class Compagne
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\ManyToOne(inversedBy: 'compagnes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?GroupeMerchandiser $GroupeMerchandiser = null;

    #[ORM\ManyToMany(targetEntity: Produit::class, inversedBy: 'compagnes')]
    private Collection $Produit;

    #[ORM\ManyToMany(targetEntity: PointVente::class, inversedBy: 'compagnes')]
    private Collection $PointVente;

    #[ORM\OneToMany(mappedBy: 'Compagne', targetEntity: Visite::class)]
    private Collection $visites;

    public function __construct()
    {
        $this->Produit = new ArrayCollection();
        $this->PointVente = new ArrayCollection();
        $this->visites = new ArrayCollection();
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

    public function getGroupeMerchandiser(): ?GroupeMerchandiser
    {
        return $this->GroupeMerchandiser;
    }

    public function setGroupeMerchandiser(?GroupeMerchandiser $GroupeMerchandiser): self
    {
        $this->GroupeMerchandiser = $GroupeMerchandiser;

        return $this;
    }

    /**
     * @return Collection<int, Produit> 
     */
    public function getProduit(): Collection
    {
        return $this->Produit;
    }

    public function addProduit(Produit $produit): self
    {
        if (!$this->Produit->contains($produit)) {
            $this->Produit->add($produit);
        }

        return $this;
    }

    public function removeProduit(Produit $produit): self
    {
        $this->Produit->removeElement($produit);

        return $this;
    }

    /**
     * @return Collection<int, PointVente>
     */
    public function getPointVente(): Collection
    {
        return $this->PointVente;
    }

    public function addPointVente(PointVente $pointVente): self
    {
        if (!$this->PointVente->contains($pointVente)) {
            $this->PointVente->add($pointVente);
        }

        return $this;
    }

    public function removePointVente(PointVente $pointVente): self
    {
        $this->PointVente->removeElement($pointVente);

        return $this;
    }

    /**
     * @return Collection<int, Visite>
     */
    public function getVisites(): Collection
    {
        return $this->visites;
    }

    public function addVisite(Visite $visite): self
    {
        if (!$this->visites->contains($visite)) {
            $this->visites->add($visite);
            $visite->setCompagne($this);
        }

        return $this;
    }

    public function removeVisite(Visite $visite): self
    {
        if ($this->visites->removeElement($visite)) {
            // set the owning side to null (unless already changed)
            if ($visite->getCompagne() === $this) {
                $visite->setCompagne(null);
            }
        }

        return $this;
    }

    public function __toString()
    {
        return $this->getNom();
    }
}
