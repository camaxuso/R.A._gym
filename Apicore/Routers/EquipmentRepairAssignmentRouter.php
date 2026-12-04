<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\EquipmentRepairAssignmentController;
use Apicore\Core\Router;

final class EquipmentRepairAssignmentRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/repair-assignments', EquipmentRepairAssignmentController::class, 'Repair Assignment');
    }
}