<?php

declare(strict_types=1);

namespace App\Support\Domain\Entity;

use App\Support\Domain\Enum\BugReportStatus;

final readonly class BugReport
{
    private function __construct(
        public ?int $id,
        public BugReportStatus $status,
        public int $userId,
        public string $description,
        public array $context,
        public \DateTimeImmutable $createdAt,
        public \DateTimeImmutable $updatedAt,
    ) {
    }

    public static function new(int $userId, string $description, array $context = []): self
    {
        return new self(
            id: null,
            status: BugReportStatus::PENDING,
            userId: $userId,
            description: $description,
            context: $context,
            createdAt: new \DateTimeImmutable('now'),
            updatedAt: new \DateTimeImmutable('now'),
        );
    }

    public function withId(int $id): self
    {
        return new self(
            id: $id,
            status: $this->status,
            userId: $this->userId,
            description: $this->description,
            context: $this->context,
            createdAt: $this->createdAt,
            updatedAt: $this->updatedAt
        );
    }
}
