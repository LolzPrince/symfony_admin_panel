<?php

namespace App\Entity;

use App\Repository\DeviceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;

#[ORM\Entity(repositoryClass: DeviceRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource()]
class Device
{
    const STATUS_ONLINE = 'online';
    const STATUS_OFFLINE = 'offline';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'devices')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(length: 20)]
    private ?string $status = self::STATUS_OFFLINE;

    #[ORM\Column]
    private bool $licenseActive = false;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $lastResponse = null;

    #[ORM\Column(length: 255)]
    private ?string $hwid = null;

    #[ORM\Column(length: 255)]
    private ?string $serialNumber = null;

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $logFilePath = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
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

    public function isLicenseActive(): bool
    {
        return $this->licenseActive;
    }

    public function setLicenseActive(bool $licenseActive): static
    {
        $this->licenseActive = $licenseActive;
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

    public function getLastResponse(): ?\DateTimeInterface
    {
        return $this->lastResponse;
    }

    public function setLastResponse(?\DateTimeInterface $lastResponse): static
    {
        $this->lastResponse = $lastResponse;
        return $this;
    }

    public function getHwid(): ?string
    {
        return $this->hwid;
    }

    public function setHwid(string $hwid): static
    {
        $this->hwid = $hwid;
        return $this;
    }

    public function getSerialNumber(): ?string
    {
        return $this->serialNumber;
    }

    public function setSerialNumber(string $serialNumber): static
    {
        $this->serialNumber = $serialNumber;
        return $this;
    }

    public function getLogFilePath(): ?string
    {
        return $this->logFilePath;
    }

    public function setLogFilePath(?string $logFilePath): static
    {
        $this->logFilePath = $logFilePath;
        return $this;
    }

    public function updateLastResponse(): static
    {
        $this->lastResponse = new \DateTime();
        return $this;
    }

    public function __toString(): string
    {
        return $this->serialNumber ?? 'Device #' . $this->id;
    }
}