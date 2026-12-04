<?php
declare(strict_types=1);

namespace Apicore\Schemas;

final class EquipmentModelSchema
{
    public static function validate(array $data, bool $partial = false): void
    {
        // En tu BD el campo es varchar(100)
        BaseSchema::validateString($data, 'name', 100, required: true, partial: $partial);
    }
}