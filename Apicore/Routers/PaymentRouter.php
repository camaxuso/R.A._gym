<?php
declare(strict_types=1);
namespace Apicore\Routers;

use Apicore\Controllers\PaymentController;
use Apicore\Core\Router;

final class PaymentRouter
{
    public static function register(Router $router): void
    {
        $router->addCrudRoutes('/payments', PaymentController::class, 'Payment');
    }
}