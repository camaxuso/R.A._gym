<?php
declare(strict_types=1);
namespace Apicore\Models;

final class UserState extends BaseModel
{
    protected const TABLE_NAME = 'user_state';
    protected const ID_COLUMN = 'id_user';
    protected const COLUMNS = ['id_state'];
}