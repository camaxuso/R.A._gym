<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Core\Database;
use Apicore\Core\Response;
use Apicore\Core\ServiceUnavailableError;
use PDOException;

final class HealthController extends BaseController
{
    // No usa modelo porque no necesita consultar una tabla específica
    protected const MODEL_CLASS = null;

    public function check(): Response
    {
        try {
            // Intenta hacer una consulta simple a la base de datos
            Database::connection()->query('SELECT 1');
        } catch (ServiceUnavailableError | PDOException) {
            // Si la base de datos está apagada o mal configurada, devuelve un error 503
            return new Response(503, ['status' => 'error', 'message' => 'Database unavailable']);
        }
        // Si la consulta funciona, devuelve un 200 OK
        return new Response(200, ['status' => 'ok', 'message' => 'Server is running']);
    }
}