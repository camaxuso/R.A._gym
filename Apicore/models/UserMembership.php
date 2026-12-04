<?php
declare(strict_types=1);
namespace Apicore\Models;

final class UserMembership extends BaseModel
{
    protected const TABLE_NAME = 'user_Membership';
    protected const ID_COLUMN = 'id_user';
    protected const COLUMNS = ['id_membership', 'date_of_enrollment'];
}