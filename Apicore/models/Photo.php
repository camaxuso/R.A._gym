<?php
declare(strict_types=1);
namespace Apicore\Models;

final class Photo extends BaseModel
{
    protected const TABLE_NAME = 'photo';
    protected const ID_COLUMN = 'id_photo';
    protected const COLUMNS = ['photo'];
}