<?php
declare(strict_types=1);

namespace Apicore\Schemas;

final class CardInfoSchema
{
    public static function validate(array $data, bool $partial = false): void
    {
        BaseSchema::validateInteger($data, 'cardnum', 1, null, required: true, partial: $partial);
        BaseSchema::validateDate($data, 'Expiry_date', required: true, partial: $partial);
        BaseSchema::validateInteger($data, 'CVV', 100, 999, required: true, partial: $partial);
    }
}