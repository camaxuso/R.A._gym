<?php
declare(strict_types=1);
namespace Apicore\Models;

final class EquipmentState extends BaseModel
{
    protected const TABLE_NAME = 'Equipment_state';
    protected const ID_COLUMN = 'id_Equipmentstate';
    protected const COLUMNS = ['state', 'reason', 'state_date'];
}