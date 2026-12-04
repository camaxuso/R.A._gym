<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\ReportController;
use Apicore\Core\Router;

final class ReportRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/reports', ReportController::class, 'Report');
    }
}