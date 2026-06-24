<?php

declare(strict_types=1);

namespace App\Support\Infrastructure\Http\Web;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BugReportPageController extends AbstractController
{
    #[Route('/', name: 'support.bug_report_page', methods: ['GET'])]
    public function __invoke(): Response
    {
        return $this->render('bug_report/index.html.twig', [
            'mockUser' => [
                'id' => 42,
                'displayName' => 'Test Pilot',
            ],
            'mockContext' => [
                'zone' => 'Northern Reach',
                'area' => 'Forgotten Bastion',
                'server' => 'EU-West-1',
            ],
        ]);
    }
}
