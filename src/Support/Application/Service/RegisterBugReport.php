<?php

declare(strict_types=1);

namespace App\Support\Application\Service;

use App\Support\Domain\Entity\BugReport;
use App\Support\Domain\Exception\CouldNotSaveException;
use App\Support\Domain\Repository\BugReportRepositoryInterface;
use Psr\Log\LoggerInterface;

final readonly class RegisterBugReport
{
    public function __construct(private BugReportRepositoryInterface $repository, private LoggerInterface $logger)
    {
    }

    /**
     * @throws CouldNotSaveException
     */
    public function execute(int $userId, string $description, array $context): int
    {
        try {
            $bugReport = $this->repository->save(BugReport::new($userId, $description, $context));
        } catch(CouldNotSaveException $e) {
            $this->logger->error($e->getMessage(), [
                'exception' => $e,
                'userId' => $userId,
                'context' => $context
            ]);
            throw $e;
        }

        return $bugReport->id;
    }
}
