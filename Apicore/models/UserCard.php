<?php
declare(strict_types=1);
namespace Apicore\Models;

final class UserCard extends BaseModel
{
    protected const TABLE_NAME = 'user_card';
    // Al ser una tabla relacional, no tiene un ID autoincremental.
    // Usaremos id_user como ID de referencia.
    protected const ID_COLUMN = 'id_user'; 
    protected const COLUMNS = ['id_card'];
}