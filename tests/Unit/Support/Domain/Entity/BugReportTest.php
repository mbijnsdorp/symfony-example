<?php

declare(strict_types=1);

namespace App\Tests\Unit\Support\Domain\Entity;


use App\Support\Domain\Entity\BugReport;
use App\Support\Domain\Enum\BugReportStatus;
use PHPUnit\Framework\TestCase;

final class BugReportTest extends TestCase
{
    public function testNewBugReportIsPending(): void
    {
        $bugReport = BugReport::new(1, 'Something does not work');
        self::assertSame(BugReportStatus::PENDING, $bugReport->status);
    }
}
