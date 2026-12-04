<?php
declare(strict_types=1);
namespace Apicore\Schemas;

final class PaymentSchema
{
    public const METHODS = ['Cash', 'Debit', 'Credit'];

    public static function validate(array $data, bool $partial = false): void
    {
        BaseSchema::validateInteger($data, 'id_user', 1, null, required: true, partial: $partial);
        BaseSchema::validateInteger($data, 'id_card', 1, null, partial: $partial);
        BaseSchema::validateNumber($data, 'sum', 0, null, required: true, partial: $partial);
        BaseSchema::validateString($data, 'reason', 100, partial: $partial);
        BaseSchema::validateDatetime($data, 'date', required: true, partial: $partial);
        BaseSchema::validateEnum($data, 'payment_method', self::METHODS, $partial);
    }
}