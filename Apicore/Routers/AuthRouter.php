<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\AuthController;
use Apicore\Core\Response;
use Apicore\Core\Router;

final class AuthRouter
{
    public static function register(Router $router): void
    {
        // Ruta para Iniciar Sesión (Pública)
        // Espera un JSON como: {"email": "correo@test.com", "password": "123456"}
        $router->addRoute(
            'POST',
            '/auth/login',
            AuthController::class,
            static fn (AuthController $controller, array $params, string $body): Response => new Response(
                200,
                ['status' => 'ok', 'data' => $controller->login(Router::jsonObject($body))],
            ),
            public: true,
        );

        // Ruta para Cerrar Sesión (Requiere Token)
        // Destruye el token en la base de datos
        $router->addRoute(
            'POST',
            '/auth/logout',
            AuthController::class,
            static function (AuthController $controller): Response {
                $controller->logout();
                return new Response(200, ['status' => 'ok', 'message' => 'Token revoked']);
            },
        );
    }
}