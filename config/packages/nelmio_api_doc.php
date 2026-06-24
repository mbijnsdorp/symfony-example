<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $container->extension('nelmio_api_doc', [
        'documentation' => [
            'info' => [
                'title' => 'My App',
                'version' => '1.0.0',
            ],
            'components' => [
                'schemas' => [
                    'InternalErrorSchema' => [
                        'description' => 'Error response object',
                        'type' => 'object',
                        'properties' => [
                            'type' => [
                                'type' => 'string',
                                'example' => 'https://tools.ietf.org/html/rfc2616#section-10',
                            ],
                            'title' => [
                                'type' => 'string',
                                'example' => 'An error occurred',
                            ],
                            'status' => [
                                'type' => 'integer',
                                'example' => 500,
                            ],
                            'detail' => [
                                'type' => 'string',
                                'example' => 'Internal server error',
                            ],
                        ],
                    ]
                ]
            ]
        ],
        'areas' => [
            'default' => [
                'path_patterns' => [
                    '^/api(?!/doc$)',
                ],
            ],
        ],
        'models' => [
            'use_jms' => false
        ]
    ]);
};
