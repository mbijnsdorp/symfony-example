<?php

declare(strict_types=1);

namespace App\Support\Domain\Repository;

use App\Support\Domain\Entity\BugReport;
use App\Support\Domain\Exception\CouldNotSaveException;

interface BugReportRepositoryInterface
{
    /**
     * @throws CouldNotSaveException
     */
    public function save(BugReport $bugReport): BugReport;
}
