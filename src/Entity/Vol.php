<?php

namespace App\Entity;

use App\Repository\VolRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VolRepository::class)]
class Vol
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $numero = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $destination = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotBlank]
    #[Assert\Type("\DateTimeInterface")]
    private ?\DateTimeInterface $dateDepart = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $avion = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Type("integer")]
    #[Assert\GreaterThanOrEqual(0)]
    private ?int $nombrePassagers = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumero(): ?string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): static
    {
        $this->numero = $numero;

        return $this;
    }

    public function getDestination(): ?string
    {
        return $this->destination;
    }

    public function setDestination(string $destination): static
    {
        $this->destination = $destination;

        return $this;
    }

    public function getDateDepart(): ?\DateTimeInterface
    {
        return $this->dateDepart;
    }

    public function setDateDepart(\DateTimeInterface $dateDepart): static
    {
        $this->dateDepart = $dateDepart;

        return $this;
    }

    public function getAvion(): ?string
    {
        return $this->avion;
    }

    public function setAvion(string $avion): static
    {
        $this->avion = $avion;

        return $this;
    }

    public function getNombrePassagers(): ?int
    {
        return $this->nombrePassagers;
    }

    public function setNombrePassagers(int $nombrePassagers): static
    {
        $this->nombrePassagers = $nombrePassagers;

        return $this;
    }
}
