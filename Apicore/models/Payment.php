<?php
declare(strict_types=1);
namespace Apicore\Models;

final class Payment extends BaseModel
{
    protected const TABLE_NAME = 'Payment';
    protected const ID_COLUMN = 'id_payment';
    protected const COLUMNS = ['id_user', 'id_card', 'sum', 'reason', 'date', 'payment_method'];
}