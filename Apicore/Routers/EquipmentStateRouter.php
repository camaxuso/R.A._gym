<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\EquipmentStateController;
use Apicore\Core\Router;

final class EquipmentStateRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/equipment-states', EquipmentStateController::class, 'Equipment State');
    }
}