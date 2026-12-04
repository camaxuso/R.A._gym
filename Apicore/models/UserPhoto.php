<?php
declare(strict_types=1);
namespace Apicore\Models;

final class UserPhoto extends BaseModel
{
    protected const TABLE_NAME = 'user_photo';
    protected const ID_COLUMN = 'id_user';
    protected const COLUMNS = ['id_photo'];
}