<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\EquipmentModel;
use Apicore\Schemas\EquipmentModelSchema;

final class EquipmentModelController extends BaseController
{
    protected const MODEL_CLASS = EquipmentModel::class;
    protected const SCHEMA = EquipmentModelSchema::class;
}