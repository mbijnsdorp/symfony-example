<?php

declare(strict_types=1);

namespace App\Support\Infrastructure\Http\Api\Response;

final readonly class CreateBugReportResponse
{
    public function __construct(
        public string $reference,
        public string $message,
    ) {
    }
}
