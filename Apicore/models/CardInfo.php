<?php
declare(strict_types=1);
namespace Apicore\Models;

final class CardInfo extends BaseModel
{
    protected const TABLE_NAME = 'cardinfo';
    protected const ID_COLUMN = 'id_card';
    protected const COLUMNS = ['cardnum', 'Expiry_date', 'CVV'];
}