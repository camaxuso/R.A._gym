<?php
declare(strict_types=1);

namespace Apicore\Schemas;

final class UserSchema
{
    public const LOCATIONS = ['OTAY', 'FUNDADORES', 'PLAYAS'];
    public const ROLES = ['client', 'employee', 'admin']; // Agregamos 'admin'

    public static function validate(array $data, bool $partial = false): void
    {
        BaseSchema::validateString($data, 'name', 50, required: true, partial: $partial);
        BaseSchema::validateString($data, 'LastnameP', 50, required: true, partial: $partial);
        BaseSchema::validateString($data, 'LastnameM', 50, partial: $partial);
        BaseSchema::validateString($data, 'phonenum', 15, partial: $partial);
        BaseSchema::validateString($data, 'email', 100, partial: $partial);
        
        BaseSchema::validateEnum($data, 'role_gym', self::ROLES, $partial);
        BaseSchema::validateEnum($data, 'location', self::LOCATIONS, $partial);
        
        if (isset($data['Password']) && !is_string($data['Password'])) {
            throw new \ValueError('Password must be a string');
        }
    }
}