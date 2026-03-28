<?php
declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\DateFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Controller\ClientUpdateAction;
use App\Controller\GetClientsByCompanyAction;
use App\Repository\ClientRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Clock\DatePoint;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClientRepository::class)]
#[ApiResource(
    operations: [
        new GetCollection(
            controller: GetClientsByCompanyAction::class
        ),
        new Post(
            denormalizationContext: ['groups' => ['client:craete:write']]
        ),
        new Delete(),
        new Patch(
            uriTemplate: '/clients/update/{id}',
            controller: ClientUpdateAction::class,
            validate: false,
            name: 'updateClient',
            denormalizationContext: ['groups' => ['client:update:write']]
        )
    ],
    normalizationContext: ['groups' => ['client:read']],
    denormalizationContext: ['groups' => ['client:write']]
)]

#[ApiFilter(SearchFilter::class,
            properties: [
                'givenName' => '',
                'email' => '',
                'password' => '',
                'company' => ''
            ])]

#[ApiFilter(DateFilter::class,
            properties: ['updatedAt'])]

#[UniqueEntity('email')]

class Client
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['client:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank()]
    #[Groups(['client:read', 'client:write', 'client:craete:write', 'client:update:write'])]
    private ?string $givenName = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank()]
    #[Assert\Email()]
    #[Groups(['client:read', 'client:write', 'client:craete:write', 'client:update:write'])]
    private ?string $email = null;

    #[ORM\Column]
    #[Assert\NotBlank()]
    #[Groups(['client:read', 'client:write'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank()]
    #[Groups(['client:read', 'client:write', 'client:craete:write', 'client:update:write'])]
    private ?Company $company = null;


    #[ORM\Column]
    #[Groups(['client:read', 'client:write'])]
    private ?\DateTimeImmutable $updatedAt = null;


    #[ORM\Column(length: 255)]
    #[Assert\NotBlank()]
    #[Groups(['client:read', 'client:write', 'client:craete:write', 'client:update:write'])]
    private ?string $password = null;

    public function __construct()
    {
        $this->createdAt = new DatePoint();
        $this->updatedAt = new DatePoint();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGivenName(): ?string
    {
        return $this->givenName;
    }

    public function setGivenName(string $givenName): static
    {
        $this->givenName = $givenName;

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
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function setCompany(?Company $company): static
    {
        $this->company = $company;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }
}
