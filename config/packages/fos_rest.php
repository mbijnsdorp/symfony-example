<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $container->extension('fos_rest', [
        'routing_loader' => false,
        'zone' => [
            [
                'path' => '^/api',
            ],
        ],
        'format_listener' => [
            'enabled' => true,
            'rules' => [
                [
                    'path' => '^/api/',
                    'priorities' => ['json'],
                    'fallback_format' => 'json',
                    'prefer_extension' => false,
                ],
            ],
        ],
        'view' => [
            'formats' => [
                'json' => true,
            ],
            'view_response_listener' => [
                'enabled' => true,
                'force' => true,
            ],
        ],
    ]);
};
