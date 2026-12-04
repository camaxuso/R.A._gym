<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\StateController;
use Apicore\Core\Router;

final class StateRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/states', StateController::class, 'State');
    }
}