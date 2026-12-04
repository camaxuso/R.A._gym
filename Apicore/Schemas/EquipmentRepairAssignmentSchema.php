<?php
declare(strict_types=1);

namespace Apicore\Schemas;

final class EquipmentRepairAssignmentSchema
{
    public static function validate(array $data, bool $partial = false): void
    {
        BaseSchema::validateInteger($data, 'id_equipment', 1, null, required: true, partial: $partial);
        BaseSchema::validateInteger($data, 'id_user', 1, null, required: true, partial: $partial);
        BaseSchema::validateString($data, 'description', 100, partial: $partial);
        BaseSchema::validateDatetime($data, 'date_start', partial: $partial);
        BaseSchema::validateDatetime($data, 'date_end', partial: $partial);
    }
}