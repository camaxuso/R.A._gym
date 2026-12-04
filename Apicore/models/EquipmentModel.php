<?php
declare(strict_types=1);

namespace Apicore\Models;

final class EquipmentModel extends BaseModel
{
    protected const TABLE_NAME = 'Equipment_model';
    protected const ID_COLUMN = 'id_model';
    protected const COLUMNS = ['name'];
}