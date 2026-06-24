<?php

declare(strict_types=1);

namespace App\Support\Infrastructure\Persistence\Repository;

use App\Support\Domain\Entity\BugReport;
use App\Support\Domain\Repository\BugReportRepositoryInterface;

final class BugReportRepository implements BugReportRepositoryInterface
{
    public function save(BugReport $bugReport): BugReport
    {
        // JSON serialize the context, save the bug report
        // Catch potential exceptions and throw as CouldNotSaveException
        return $bugReport->withId(21);
    }
}
