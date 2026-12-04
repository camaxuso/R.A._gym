<?php
declare(strict_types=1);

namespace Apicore\Schemas;

final class ReportSchema
{
    // Valores permitidos según tu ENUM en MySQL
    public const SENTENCES = ['Banned', 'Sanction'];

    public static function validate(array $data, bool $partial = false): void
    {
        BaseSchema::validateInteger($data, 'id_user', 1, null, required: true, partial: $partial);
        BaseSchema::validateString($data, 'reason', 100, partial: $partial);
        BaseSchema::validateEnum($data, 'sentence', self::SENTENCES, $partial);
        BaseSchema::validateDatetime($data, 'time', required: true, partial: $partial);
        BaseSchema::validateString($data, 'timeSanctioned', 20, partial: $partial);
    }
}