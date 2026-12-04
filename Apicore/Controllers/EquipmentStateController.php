<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\EquipmentState;
use Apicore\Schemas\EquipmentStateSchema;

final class EquipmentStateController extends BaseController
{
    protected const MODEL_CLASS = EquipmentState::class;
    protected const SCHEMA = EquipmentStateSchema::class;
}