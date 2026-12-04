<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\UserStateController;
use Apicore\Core\Router;

final class UserStateRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/user-states', UserStateController::class, 'User State');
    }
}