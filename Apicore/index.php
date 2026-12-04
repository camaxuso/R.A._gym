<?php
declare(strict_types=1);

/**
 * Front controller: el único archivo que el servidor embebido de PHP ejecuta.
 *
 * Capa: punto de entrada. Todo lo demás vive en Core\Application, por lo que 
 * este archivo solo conecta el autoloader y arranca la aplicación.
 *
 * Inícialo con:  php -S localhost:8000 index.php
 */

use Apicore\Core\Application;

require __DIR__ . '/Core/Autoloader.php';

Application::boot()->run();