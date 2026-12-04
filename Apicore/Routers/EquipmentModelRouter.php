<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\EquipmentModelController;
use Apicore\Core\Router;

final class EquipmentModelRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/equipment-models', EquipmentModelController::class, 'Equipment Model');
    }
}