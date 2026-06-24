<?php

declare(strict_types=1);

namespace App\Support\Infrastructure\Http\Api\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateBugReportContextDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 120)]
        public string $zone,
        #[Assert\NotBlank]
        #[Assert\Length(max: 120)]
        public string $area,
        #[Assert\NotBlank]
        #[Assert\Length(max: 120)]
        public string $server,
    ) {
    }
}
