<?php
declare(strict_types=1);

namespace Apicore\Models;

final class User extends BaseModel
{
    protected const TABLE_NAME = 'usergym';
    protected const ID_COLUMN = 'id_user';
    protected const COLUMNS = [
        'name', 'LastnameP', 'LastnameM', 'phonenum', 'email', 
        'password', 'role_gym', 'location'
    ];
    protected const HIDDEN_COLUMNS = ['password'];

    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM ' . static::TABLE_NAME . ' WHERE email = ?');
        $statement->execute([$email]);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    /** Obtiene el estado actual del usuario desde la tabla normalizada */
    public function getUserStatus(int $userId): ?string
    {
        $sql = 'SELECT s.state FROM user_state us 
                JOIN state s ON us.id_state = s.id_state 
                WHERE us.id_user = ? 
                ORDER BY us.id_user DESC LIMIT 1';
        
        $statement = $this->pdo->prepare($sql);
        $statement->execute([$userId]);
        $result = $statement->fetchColumn();
        return $result === false ? null : (string) $result;
    }
           public function getClientDetails(int $userId): ?array
    {
        // Agregamos u.location al SELECT
        $sql = 'SELECT u.id_user, u.name, u.LastnameP, u.LastnameM, u.email, 
                       u.role_gym, u.location, s.state as user_state, m.membership as current_membership
                FROM usergym u
                LEFT JOIN user_state us ON u.id_user = us.id_user
                LEFT JOIN state s ON us.id_state = s.id_state
                LEFT JOIN user_Membership um ON u.id_user = um.id_user
                LEFT JOIN Membership m ON um.id_membership = m.id_membership
                WHERE u.id_user = ? LIMIT 1';
        
        $statement = $this->pdo->prepare($sql);
        $statement->execute([$userId]);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }
}