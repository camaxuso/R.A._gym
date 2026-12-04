<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Controllers\UserController;
use Apicore\Controllers\PhotoController;
use Apicore\Core\Router;
use Apicore\Core\Response;

final class UserRouter
{
    public static function register(Router $router): void
    {
        // 1. Detalles del usuario (con estado y membresía)
        $router->addRoute(
            'GET',
            '/users/{id}/details',
            UserController::class,
            static function (UserController $controller, array $params): Response {
                $details = $controller->getDetails($params['id']);
                return $details ? new Response(200, ['status' => 'ok', 'data' => $details]) : Response::error(404, 'User not found');
            }
        );

        // 2. Obtener la foto
        $router->addRoute(
            'GET',
            '/users/{id}/photo',
            UserController::class,
            static function (UserController $controller, array $params): Response {
                $photo = $controller->getPhoto($params['id']);
                if (!$photo) return Response::error(404, 'Photo not found');
                return new Response(200, ['status' => 'ok', 'data' => ['photo' => $photo]]);
            }
        );

        // 3. Subir foto
        $router->addRoute(
            'POST',
            '/users/{id}/photo',
            PhotoController::class,
            static function (PhotoController $controller, array $params, string $body): Response {
                $data = Router::jsonObject($body);
                if (empty($data['image_base64'])) {
                    return Response::error(400, 'Image is required');
                }
                $controller->uploadForUser((int)$params['id'], $data['image_base64']);
                return new Response(200, ['status' => 'ok', 'message' => 'Photo uploaded']);
            }
        );

        // 4. Actualizar estado y membresía
        $router->addRoute(
            'POST',
            '/users/{id}/update-status',
            UserController::class,
            static function (UserController $controller, array $params, string $body): Response {
                $controller->updateStatusAndMembership($params['id'], Router::jsonObject($body));
                return new Response(200, ['status' => 'ok', 'message' => 'Status updated']);
            }
        );

        // 5. Obtener datos del usuario autenticado (rol fresco desde BD)
        $router->addRoute(
            'GET',
            '/users/me',
            UserController::class,
            static function (UserController $controller): Response {
                $me = $controller->getMe();
                return $me ? new Response(200, ['status' => 'ok', 'data' => $me]) : Response::error(404, 'User not found');
            }
        );

        // 6. Rutas generales (POST ya NO es público: solo admin/employee pueden crear)
        $router->addCrudRoutes('/users', UserController::class, 'User');
    }
}