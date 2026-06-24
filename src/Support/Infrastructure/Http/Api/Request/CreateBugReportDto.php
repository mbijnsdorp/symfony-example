<?php

declare(strict_types=1);

namespace App\Support\Infrastructure\Http\Api\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateBugReportDto
{
    public function __construct(
        #[Assert\Positive]
        public int $userId,
        #[Assert\Valid]
        public CreateBugReportContextDto $context,
        #[Assert\NotBlank]
        #[Assert\Length(max: 2000)]
        public string $description,
    ) {
    }
}
