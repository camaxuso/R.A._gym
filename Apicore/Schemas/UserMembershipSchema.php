<?php
declare(strict_types=1);

namespace Apicore\Schemas;

final class UserMembershipSchema
{
    public static function validate(array $data, bool $partial = false): void
    {
        BaseSchema::validateInteger($data, 'id_user', 1, null, required: true, partial: $partial);
        BaseSchema::validateInteger($data, 'id_membership', 1, null, required: true, partial: $partial);
        BaseSchema::validateDatetime($data, 'date_of_enrollment', partial: $partial);
    }
}