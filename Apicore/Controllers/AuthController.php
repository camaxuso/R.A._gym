<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Core\RateLimiter;
use Apicore\Core\Security;
use Apicore\Core\Settings;
use Apicore\Core\UnauthorizedError;
use Apicore\Models\User;
use Apicore\Models\UserToken;
use Apicore\Services\TokenService;
use ValueError;

final class AuthController extends BaseController
{
    protected const MODEL_CLASS = User::class;
    private static ?RateLimiter $limiter = null;
    private static ?string $dummyHash = null;

    public function login(array $data): array
    {
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        
        if (!$email || !$password) {
            throw new ValueError('Email and password are required');
        }

        $key = strtolower((string)$email);
        $limiter = self::limiter();
        $limiter->check($key);
        
        $user = $this->model->findByEmail((string)$email);
        
        // 1. Validar contraseña (usando el hash PBKDF2)
        if ($user === null || !Security::verifyPassword((string)$password, (string) $user['password'])) {
            if ($user === null) {
                Security::verifyPassword((string)$password, self::dummyHash());
            }
            $limiter->fail($key);
            throw new UnauthorizedError('Invalid credentials');
        }

        // 2. Validar estado usando las tablas normalizadas user_state -> state
        $estado = $this->model->getUserStatus((int) $user['id_user']);
        // Aceptamos 'Active' o 'Activo' para evitar problemas con los acentos
        if ($estado !== 'Active' && $estado !== 'Activo') {
            throw new UnauthorizedError('User is not active');
        }

        // 3. Generar el token JWT
        $limiter->reset($key);

        $settings = Settings::instance();
        $tokens = new UserToken();
        try {
            $tokens->deleteExpired();
            [$token, $payload] = TokenService::generateToken(
                (int) $user['id_user'],
                (string) $user['role_gym'],
                $settings->TOKEN_LIFETIME_MINUTES,
                $settings->TOKEN_MIN_REMAINING_MINUTES,
                false,
                $tokens
            );
        } finally {
            $tokens->close();
        }
        return TokenService::buildTokenResponse($token, $payload);
    }

    public function logout(): void
    {
        TokenService::revokeToken((string) $this->authToken);
    }

    private static function limiter(): RateLimiter
    {
        return self::$limiter ??= new RateLimiter();
    }

    private static function dummyHash(): string
    {
        return self::$dummyHash ??= Security::hashPassword('timing-equalizer');
    }
}