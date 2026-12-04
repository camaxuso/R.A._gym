<?php
declare(strict_types=1);

namespace Apicore\Routers;

use Apicore\Core\Router;
use RuntimeException;

/**
 * Descubre y registra las clases de rutas sin editar el index.php.
 */
final class RouterRegistry
{
    public static function registerAll(Router $router): void
    {
        $files = glob(__DIR__ . '/*Router.php') ?: [];
        sort($files); // Orden alfabético estable

        foreach ($files as $file) {
            $class = __NAMESPACE__ . '\\' . basename($file, '.php');
            if (!is_callable([$class, 'register'])) {
                throw new RuntimeException($class . ' must define register(Router $router)');
            }
            $class::register($router);
        }
    }
}