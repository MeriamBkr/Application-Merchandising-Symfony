<?php

namespace App\Entity;

use App\Repository\ProduitRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProduitRepository::class)]
class Produit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    // #[ORM\Column(length: 255)]
    // private ?string $reference = null;



    // #[ORM\Column(type: Types::DATE_MUTABLE)]
    // private ?\DateTimeInterface $dateCreation = null;

 

    #[ORM\ManyToOne(inversedBy: 'produits')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Marque $Marque = null;

    #[ORM\ManyToOne(inversedBy: 'produits')]
    #[ORM\JoinColumn(nullable: false)]
    private ?SousCategorie $SousCategorie = null;

    #[ORM\ManyToOne(inversedBy: 'produits')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Societe $Societe = null;

    #[ORM\ManyToMany(targetEntity: Compagne::class, mappedBy: 'Produit')]
    private Collection $compagnes;

    #[ORM\OneToMany(mappedBy: 'Produit', targetEntity: Visite::class)]
    private Collection $visites;

   



    public function __construct()
    {
        $this->compagnes = new ArrayCollection();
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

    // public function getReference(): ?string
    // {
    //     return $this->reference;
    // }

    // public function setReference(string $reference): self
    // {
    //     $this->reference = $reference;

    //     return $this;
    // }

    

    // public function getDateCreation(): ?\DateTimeInterface
    // {
    //     return $this->dateCreation;
    // }

    // public function setDateCreation(\DateTimeInterface $dateCreation): self
    // {
    //     $this->dateCreation = $dateCreation;

    //     return $this;
    // }

  

    public function getMarque(): ?Marque
    {
        return $this->Marque;
    }

    public function setMarque(?Marque $Marque): self
    {
        $this->Marque = $Marque;

        return $this;
    }

    public function getSousCategorie(): ?SousCategorie
    {
        return $this->SousCategorie;
    }

    public function setSousCategorie(?SousCategorie $SousCategorie): self
    {
        $this->SousCategorie = $SousCategorie;

        return $this;
    }

    public function getSociete(): ?Societe
    {
        return $this->Societe; 
    }

    public function setSociete(?Societe $Societe): self
    {
        $this->Societe = $Societe;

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
            $compagne->addProduit($this);
        }

        return $this;
    }

    public function removeCompagne(Compagne $compagne): self
    {
        if ($this->compagnes->removeElement($compagne)) {
            $compagne->removeProduit($this);
        }

        return $this;
    }

    public function __toString()
    {
        return $this->getNom();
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
            $visite->setProduit($this);
        }

        return $this;
    }

    public function removeVisite(Visite $visite): self
    {
        if ($this->visites->removeElement($visite)) {
            // set the owning side to null (unless already changed)
            if ($visite->getProduit() === $this) {
                $visite->setProduit(null);
            }
        }

        return $this;
    }


    

    
}
