<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\ProfessorRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProfessorRepository::class)]
#[ApiResource]
class Professor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    private ?string $lastName = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    #[ORM\ManyToOne(
        inversedBy: 'professors',
        targetEntity: University::class
    )]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?University $university = null;

    #[ORM\Column(length: 100)]
    private ?string $country = null;

    #[ORM\Column(length: 255)]
    private ?string $specialty = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $googleScholar = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $orcid = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $researchGate = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $scopusId = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $webOfScience = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 50)]
    private ?string $status = 'active';

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $lastContact = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $nextMeeting = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getUniversity(): ?University
    {
        return $this->university;
    }

    public function setUniversity(?University $university): static
    {
        $this->university = $university;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getSpecialty(): ?string
    {
        return $this->specialty;
    }

    public function setSpecialty(string $specialty): static
    {
        $this->specialty = $specialty;

        return $this;
    }

    public function getGoogleScholar(): ?string
    {
        return $this->googleScholar;
    }

    public function setGoogleScholar(?string $googleScholar): static
    {
        $this->googleScholar = $googleScholar;

        return $this;
    }

    public function getOrcid(): ?string
    {
        return $this->orcid;
    }

    public function setOrcid(?string $orcid): static
    {
        $this->orcid = $orcid;

        return $this;
    }

    public function getResearchGate(): ?string
    {
        return $this->researchGate;
    }

    public function setResearchGate(?string $researchGate): static
    {
        $this->researchGate = $researchGate;

        return $this;
    }

    public function getScopusId(): ?string
    {
        return $this->scopusId;
    }

    public function setScopusId(?string $scopusId): static
    {
        $this->scopusId = $scopusId;

        return $this;
    }

    public function getWebOfScience(): ?string
    {
        return $this->webOfScience;
    }

    public function setWebOfScience(?string $webOfScience): static
    {
        $this->webOfScience = $webOfScience;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getLastContact(): ?\DateTimeImmutable
    {
        return $this->lastContact;
    }

    public function setLastContact(
        ?\DateTimeImmutable $lastContact
    ): static {
        $this->lastContact = $lastContact;

        return $this;
    }

    public function getNextMeeting(): ?\DateTimeImmutable
    {
        return $this->nextMeeting;
    }

    public function setNextMeeting(
        ?\DateTimeImmutable $nextMeeting
    ): static {
        $this->nextMeeting = $nextMeeting;

        return $this;
    }
}