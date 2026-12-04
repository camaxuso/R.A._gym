<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\CardInfoController;
use Apicore\Core\Router;

final class CardInfoRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/cards', CardInfoController::class, 'Card');
    }
}