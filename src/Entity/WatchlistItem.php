<?php

namespace App\Entity;

use App\Repository\WatchlistItemRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WatchlistItemRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_watchlist_user_movie', columns: ['user_id', 'movie_id'])]
#[UniqueEntity(fields: ['user', 'movie'], errorPath: 'movie', message: 'Ce film est déjà dans votre liste.')]
class WatchlistItem
{
    public const STATUS_TO_WATCH = 'to_watch';
    public const STATUS_WATCHED = 'watched';
    public const STATUSES = [self::STATUS_TO_WATCH, self::STATUS_WATCHED];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Choisissez un film.')]
    private ?Movie $movie = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: self::STATUSES, message: 'Statut invalide.')]
    private string $status = self::STATUS_TO_WATCH;

    #[ORM\Column(length: 500, nullable: true)]
    #[Assert\Length(max: 500, maxMessage: '{{ limit }} caractères maximum.')]
    private ?string $note = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $watchedAt = null;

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

    public function getMovie(): ?Movie
    {
        return $this->movie;
    }

    public function setMovie(?Movie $movie): static
    {
        $this->movie = $movie;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): static
    {
        $this->note = $note;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    /** Règle métier : la date de visionnage suit le statut. */
    public function setStatus(string $status): static
    {
        $this->status = $status;

        if (self::STATUS_WATCHED === $status) {
            $this->watchedAt ??= new \DateTimeImmutable();
        } else {
            $this->watchedAt = null;
        }

        return $this;
    }

    public function isWatched(): bool
    {
        return self::STATUS_WATCHED === $this->status;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getWatchedAt(): ?\DateTimeImmutable
    {
        return $this->watchedAt;
    }
}
