<?php
declare(strict_types=1);

namespace Apicore\Schemas;

final class MembershipSchema
{
    public static function validate(array $data, bool $partial = false): void
    {
        // En tu BD el campo es varchar(10)
        BaseSchema::validateString($data, 'membership', 10, required: true, partial: $partial);
    }
}