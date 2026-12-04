<?php
declare(strict_types=1);
namespace Apicore\Models;

final class Report extends BaseModel
{
    protected const TABLE_NAME = 'reports';
    protected const ID_COLUMN = 'id_report';
    protected const COLUMNS = ['id_user', 'reason', 'sentence', 'time', 'timeSanctioned'];
}