<?php
declare(strict_types=1);

namespace Apicore\Schemas;

final class EquipmentSchema
{
    // Valores permitidos según tu ENUM en MySQL
    public const LOCATIONS = ['Playas', 'Otay', 'Fundadores'];

    public static function validate(array $data, bool $partial = false): void
    {
        BaseSchema::validateInteger($data, 'id_model', 1, null, required: true, partial: $partial);
        BaseSchema::validateInteger($data, 'id_Equipmentstate', 1, null, required: true, partial: $partial);
        BaseSchema::validateEnum($data, 'location', self::LOCATIONS, $partial);
    }
}