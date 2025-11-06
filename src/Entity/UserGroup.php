<?php

namespace App\Entity;

use App\Repository\UserGroupRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;

#[ORM\Entity(repositoryClass: UserGroupRepository::class)]
#[ApiResource()]
class UserGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private bool $widgetConfigurationEnabled = true;

    #[ORM\Column]
    private bool $widgetAppearanceSettingsEnabled = true;

    #[ORM\Column]
    private bool $browserLinksManagementEnabled = true;

    #[ORM\Column]
    private bool $appManagementEnabled = true;

    #[ORM\Column]
    private bool $businessCardScreenEnabled = true;

    #[ORM\OneToMany(mappedBy: 'userGroup', targetEntity: User::class)]
    private Collection $users;

    public function __construct()
    {
        $this->users = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function isWidgetConfigurationEnabled(): bool
    {
        return $this->widgetConfigurationEnabled;
    }

    public function setWidgetConfigurationEnabled(bool $widgetConfigurationEnabled): static
    {
        $this->widgetConfigurationEnabled = $widgetConfigurationEnabled;
        return $this;
    }

    public function isWidgetAppearanceSettingsEnabled(): bool
    {
        return $this->widgetAppearanceSettingsEnabled;
    }

    public function setWidgetAppearanceSettingsEnabled(bool $widgetAppearanceSettingsEnabled): static
    {
        $this->widgetAppearanceSettingsEnabled = $widgetAppearanceSettingsEnabled;
        return $this;
    }

    public function isBrowserLinksManagementEnabled(): bool
    {
        return $this->browserLinksManagementEnabled;
    }

    public function setBrowserLinksManagementEnabled(bool $browserLinksManagementEnabled): static
    {
        $this->browserLinksManagementEnabled = $browserLinksManagementEnabled;
        return $this;
    }

    public function isAppManagementEnabled(): bool
    {
        return $this->appManagementEnabled;
    }

    public function setAppManagementEnabled(bool $appManagementEnabled): static
    {
        $this->appManagementEnabled = $appManagementEnabled;
        return $this;
    }

    public function isBusinessCardScreenEnabled(): bool
    {
        return $this->businessCardScreenEnabled;
    }

    public function setBusinessCardScreenEnabled(bool $businessCardScreenEnabled): static
    {
        $this->businessCardScreenEnabled = $businessCardScreenEnabled;
        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setUserGroup($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getUserGroup() === $this) {
                $user->setUserGroup(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->name ?? '';
    }
}