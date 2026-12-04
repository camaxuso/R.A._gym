<?php
declare(strict_types=1);

namespace Apicore\Schemas;

final class EquipmentStateSchema
{
    // Valores permitidos según tu ENUM en MySQL
    public const STATES = ['in use', 'broken', 'in repair'];

    public static function validate(array $data, bool $partial = false): void
    {
        BaseSchema::validateEnum($data, 'state', self::STATES, $partial);
        BaseSchema::validateString($data, 'reason', 100, partial: $partial);
        BaseSchema::validateDatetime($data, 'state_date', required: true, partial: $partial);
    }
}