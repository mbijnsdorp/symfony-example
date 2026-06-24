<?php

declare(strict_types=1);

namespace App\Support\Infrastructure\Http\Api;

use App\Support\Application\Service\RegisterBugReport;
use App\Support\Domain\Exception\CouldNotSaveException;
use App\Support\Infrastructure\Http\Api\Request\CreateBugReportDto;
use App\Support\Infrastructure\Http\Api\Response\CreateBugReportResponse;
use FOS\RestBundle\Controller\Annotations\View;
use Nelmio\ApiDocBundle\Attribute as Nelmio;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag('Support')]
final class BugReportController extends AbstractController
{
    /**
     * @throws CouldNotSaveException
     */
    #[Route('/bug-reports', name: 'support.create_bug_report', methods: ['POST'])]
    #[OA\Post(
        description: 'Create a new bug report',
        summary: 'Create a new bug report',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: new Model(type: CreateBugReportDto::class),
            ),
        )
    )]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Bug report created',
        content: new OA\JsonContent(
            ref: new Nelmio\Model(type: CreateBugReportResponse::class),
        ),
    )]
    #[OA\Response(
        response: Response::HTTP_INTERNAL_SERVER_ERROR,
        description: 'An internal server error occurred',
        content: new OA\JsonContent(
            ref: '#/components/schemas/InternalErrorSchema',
        )
    )]
    #[View(statusCode: Response::HTTP_CREATED)]
    public function createNew(#[MapRequestPayload] CreateBugReportDto $createBugReportDto, RegisterBugReport $registerBugReport): CreateBugReportResponse
    {
        $context = [
            'area' => $createBugReportDto->context->area,
            'zone' => $createBugReportDto->context->zone,
            'server' => $createBugReportDto->context->server,
        ];

        $bugReportId = $registerBugReport->execute(
            $createBugReportDto->userId,
            $createBugReportDto->description,
            $context,
        );

        return new CreateBugReportResponse(
            reference: (string) $bugReportId,
            message: 'Bug report received',
        );
    }
}
