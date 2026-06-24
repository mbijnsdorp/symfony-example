<?php

declare(strict_types=1);

namespace App\Tests\Unit\Support\Application\Service;

use App\Support\Application\Service\RegisterBugReport;
use App\Support\Domain\Entity\BugReport;
use App\Support\Domain\Exception\CouldNotSaveException;
use App\Support\Domain\Repository\BugReportRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class RegisterBugReportTest extends TestCase
{
    private BugReportRepositoryInterface&MockObject $repository;
    private LoggerInterface&MockObject $logger;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(BugReportRepositoryInterface::class);
        $this->logger = $this->createMock(LoggerInterface::class);
    }

    public function testExecuteSavesBugReportAndReturnsItsId(): void
    {
        $service = new RegisterBugReport($this->repository, $this->logger);
        $userId = 13;
        $description = 'Can not progress';
        $context = [];
        $bugReport = BugReport::new($userId, $description, $context);
        $bugReportWithId = $bugReport->withId(1001);

        $this->repository
            ->expects($this->once())
            ->method('save')
            ->with(self::callback(static function (BugReport $bugReport) use ($userId, $description, $context): bool {
                self::assertNull($bugReport->id);
                self::assertSame($userId, $bugReport->userId);
                self::assertSame($description, $bugReport->description);
                self::assertSame($context, $bugReport->context);

                return true;
            }))
            ->willReturn($bugReportWithId);

        $this->logger
            ->expects($this->never())
            ->method('error');

        self::assertSame(1001, $service->execute($userId, $description, $context));
    }

    public function testExecuteLogsAndRethrowsWhenSavingFails(): void
    {
        $service = new RegisterBugReport($this->repository, $this->logger);
        $userId = 14;
        $description = 'Stuck at town';
        $context = [];
        $exception = new CouldNotSaveException('DB write failed');

        $this->repository
            ->expects($this->once())
            ->method('save')
            ->willThrowException($exception);

        $this->logger
            ->expects($this->once())
            ->method('error')
            ->with(
                $exception->getMessage(),
                [
                    'exception' => $exception,
                    'userId' => $userId,
                    'context' => $context,
                ],
            );

        $this->expectExceptionObject($exception);

        $service->execute($userId, $description, $context);
    }
}
