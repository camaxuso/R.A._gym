<?php
declare(strict_types=1);

namespace Apicore\Services;

use Apicore\Core\Security;
use Apicore\Core\Settings;
use Apicore\Core\UnauthorizedError;
use Apicore\Models\UserToken;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Token service: ciclo de vida de los tokens (crear, validar, revocar).
 * 
 * Capa: services. Se encarga de las reglas de negocio sobre los tokens.
 * No sabe nada de HTTP (no hay Requests ni Responses aquí).
 */
final class TokenService
{
    /**
     * Los tokens persistentes se guardan con una fecha de expiración lejana
     * porque la columna TokenExpiration en la base de datos no acepta nulos.
     */
    public const PERSISTENT_EXPIRATION = '9999-12-31 23:59:59';

    /**
     * Crea un token firmado (JWT) y guarda su hash en la tabla `users_tokens`.
     *
     * @return array{0: string, 1: array<string, mixed>}
     */
    public static function generateToken(
        int $userId,
        string $role,
        int $lifetimeMinutes,
        int $minRemainingMinutes,
        bool $persistent = false,
        ?UserToken $tokenModel = null,
    ): array {
        $payload = Security::generatePayload($userId, $role, $lifetimeMinutes, $minRemainingMinutes, $persistent);
        $token = Security::encodeToken($payload);

        $expiration = $persistent
            ? self::PERSISTENT_EXPIRATION
            : gmdate('Y-m-d H:i:s', (int) $payload['exp']);
            
        $model = $tokenModel ?? new UserToken();
        try {
            $model->create([
                'UserId' => $userId,
                'TokenHash' => Security::hashToken($token),
                'TokenExpiration' => $expiration,
                'TokenCreatedAt' => gmdate('Y-m-d H:i:s'),
            ]);
        } finally {
            if ($tokenModel === null) {
                $model->close();
            }
        }
        return [$token, $payload];
    }

    /**
     * Formatea la respuesta del login para enviarla al cliente (frontend).
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public static function buildTokenResponse(string $token, array $payload): array
    {
        $expiresAt = isset($payload['exp']) ? self::isoformatFromTimestamp((int) $payload['exp']) : null;
        return [
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt,
            'persistent' => !isset($payload['exp']),
            'min_remaining_minutes' => $payload['min_remaining_minutes'],
        ];
    }

    /**
     * Valida un token y devuelve su payload.
     * 
     * Revisa que la firma sea correcta, que no haya expirado, que exista en
     * la base de datos (que no haya sido revocado) y que el usuario esté activo.
     *
     * @return array<string, mixed>
     */
    public static function decodeToken(string $token): array
    {
        // 1. Verificación criptográfica (firma y fecha de expiración del JWT)
        $payload = Security::verifyToken($token);
        
        // 2. Verificación en base de datos (que no lo hayan borrado con Logout)
        $model = new UserToken();
        try {
            $state = $model->getUserState(Security::hashToken($token));
        } finally {
            $model->close();
        }
        
        if ($state === null) {
            throw new UnauthorizedError('Token revoked or unknown');
        }
        
        [$status, $role] = $state;
        
        // 3. Verificación de que el usuario siga activo (usando la tabla state)
        if ($status !== 'Active' && $status !== 'Activo') {
            throw new UnauthorizedError('User inactive or not found');
        }
        
        // El rol se lee de la base de datos en cada petición, 
        // así un cambio de rol (ej. de client a employee) aplica al instante.
        $payload['role'] = $role;
        
        return $payload;
    }

    /**
     * Elimina el token de la base de datos (Cerrar Sesión).
     */
    public static function revokeToken(string $token): bool
    {
        $model = new UserToken();
        try {
            return $model->deleteByHash(Security::hashToken($token)) > 0;
        } finally {
            $model->close();
        }
    }

    /**
     * Convierte un timestamp a formato ISO 8601 con la zona horaria de la app.
     */
    public static function isoformatFromTimestamp(int $epoch): string
    {
        $timezone = new DateTimeZone(Settings::instance()->APP_TIMEZONE);
        return (new DateTimeImmutable('@' . $epoch))->setTimezone($timezone)->format('Y-m-d\TH:i:sP');
    }
}