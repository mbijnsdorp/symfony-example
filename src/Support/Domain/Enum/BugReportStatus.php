<?php

declare(strict_types=1);

namespace App\Support\Domain\Enum;

enum BugReportStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
}
