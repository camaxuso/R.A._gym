<?php
declare(strict_types=1);

namespace Apicore\Models;

final class State extends BaseModel
{
    protected const TABLE_NAME = 'state';
    protected const ID_COLUMN = 'id_state';
    protected const COLUMNS = ['state'];
}