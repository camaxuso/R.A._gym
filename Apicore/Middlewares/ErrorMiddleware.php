<?php
declare(strict_types=1);

namespace Apicore\Middlewares;

use Apicore\Core\AppError;
use Apicore\Core\Logger;
use Apicore\Core\Request;
use Apicore\Core\Response;
use Apicore\Core\Settings;
use Closure;
use Throwable;
use ValueError;

final class ErrorMiddleware extends Middleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            return $next($request);
        } catch (AppError | ValueError $error) {
            return Response::error(AppError::statusOf($error), $error->getMessage());
        } catch (Throwable $error) {
            Logger::exception('Unhandled error on ' . $request->method . ' ' . $request->path);

            // En producción NO se exponen rutas ni líneas
            $message = Settings::instance()->DEBUG
                ? $error->getMessage() . ' en ' . $error->getFile() . ':' . $error->getLine()
                : 'Internal server error';

            return Response::error(500, $message);
        }
    }
}