<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\MembershipController;
use Apicore\Core\Router;

final class MembershipRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/memberships', MembershipController::class, 'Membership');
    }
}