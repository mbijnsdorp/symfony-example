<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $container->extension('jms_serializer', [
        'visitors' => [
            'json_serialization' => [
                'options' => [
                    'JSON_UNESCAPED_SLASHES',
                ],
            ],
        ],
    ]);
};
