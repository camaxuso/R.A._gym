<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\UserMembershipController;
use Apicore\Core\Router;

final class UserMembershipRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/user-memberships', UserMembershipController::class, 'User Membership');
    }
}