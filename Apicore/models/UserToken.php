<?php
declare(strict_types=1);

namespace Apicore\Models;

final class UserToken extends BaseModel
{
    protected const TABLE_NAME = 'users_tokens';
    protected const ID_COLUMN = 'TokenId';
    protected const COLUMNS = ['UserId', 'TokenHash', 'TokenExpiration', 'TokenCreatedAt'];

    /** Elimina registros según una columna y valor (usado para revocar tokens). */
    private function deleteWhere(string $column, int|string $value): int
    {
        $statement = $this->pdo->prepare('DELETE FROM ' . static::TABLE_NAME . " WHERE $column = ?");
        $statement->execute([$value]);
        return $statement->rowCount();
    }

    /**
     * Obtiene el estado actual del usuario y su rol a partir del token.
     * Hace un JOIN con tus tablas personalizadas de la base de datos 'gym'.
     */
    public function getUserState(string $tokenHash): ?array
    {
        // Buscamos el token, verificamos que no haya expirado, y consultamos el estado (state/user_state) y rol (usergym)
        $sql = 'SELECT s.state as UserStatus, u.role_gym as UserRole 
                FROM ' . static::TABLE_NAME . ' t 
                JOIN usergym u ON u.id_user = t.UserId 
                LEFT JOIN user_state us ON u.id_user = us.id_user
                LEFT JOIN state s ON us.id_state = s.id_state
                WHERE t.TokenHash = ? AND t.TokenExpiration > UTC_TIMESTAMP()';
                
        $statement = $this->pdo->prepare($sql);
        $statement->execute([$tokenHash]);
        $row = $statement->fetch();
        
        // Si el token no existe, expiró o el usuario fue borrado, retorna null (401 Unauthorized)
        return $row === false ? null : [(string) ($row['UserStatus'] ?? 'Active'), (string) $row['UserRole']];
    }

    /** Revoca un token específico (Cerrar sesión). */
    public function deleteByHash(string $tokenHash): int
    {
        return $this->deleteWhere('TokenHash', $tokenHash);
    }

    /** Limpieza: borra los tokens que ya caducaron en la base de datos. */
    public function deleteExpired(): int
    {
        $statement = $this->pdo->query(
            'DELETE FROM ' . static::TABLE_NAME . ' WHERE TokenExpiration < UTC_TIMESTAMP()'
        );
        return $statement === false ? 0 : $statement->rowCount();
    }

    /** Revoca todos los tokens de un usuario (por ejemplo, si es eliminado). */
    public function deleteByUser(int|string $userId): int
    {
        return $this->deleteWhere('UserId', $userId);
    }
}