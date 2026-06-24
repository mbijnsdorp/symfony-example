<?php

declare(strict_types=1);

use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return static function (RoutingConfigurator $routes): void {
    $routes->import('../src/Support/Infrastructure/Http/Api/', 'attribute')
        ->prefix('/api');

    $routes->import('../src/Support/Infrastructure/Http/Web/', 'attribute');
};
