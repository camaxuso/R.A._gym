<?php
declare(strict_types=1);

namespace Apicore\Models;

final class Membership extends BaseModel
{
    protected const TABLE_NAME = 'Membership';
    protected const ID_COLUMN = 'id_membership';
    protected const COLUMNS = ['membership'];
}