<?php

namespace App\Entity;

use App\Repository\EmpruntRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmpruntRepository::class)]
class Emprunt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateemprunt = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateretour = null;

    #[ORM\ManyToOne(inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    private ?utilisateur $utilisateurs = null;

    #[ORM\ManyToOne(inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    private ?livre $livre = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateemprunt(): ?\DateTime
    {
        return $this->dateemprunt;
    }

    public function setDateemprunt(\DateTime $dateemprunt): static
    {
        $this->dateemprunt = $dateemprunt;

        return $this;
    }

    public function getDateretour(): ?\DateTime
    {
        return $this->dateretour;
    }

    public function setDateretour(\DateTime $dateretour): static
    {
        $this->dateretour = $dateretour;

        return $this;
    }

    public function getUtilisateurs(): ?utilisateur
    {
        return $this->utilisateurs;
    }

    public function setUtilisateurs(?utilisateur $utilisateurs): static
    {
        $this->utilisateurs = $utilisateurs;

        return $this;
    }

    public function getLivre(): ?livre
    {
        return $this->livre;
    }

    public function setLivre(?livre $livre): static
    {
        $this->livre = $livre;

        return $this;
    }
}
