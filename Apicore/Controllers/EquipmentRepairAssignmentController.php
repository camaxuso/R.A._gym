<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\EquipmentRepairAssignment;
use Apicore\Schemas\EquipmentRepairAssignmentSchema;

final class EquipmentRepairAssignmentController extends BaseController
{
    protected const MODEL_CLASS = EquipmentRepairAssignment::class;
    protected const SCHEMA = EquipmentRepairAssignmentSchema::class;

    public function getAll(?int $page = null, ?int $size = null): array
    {
        return $this->model->getAllWithDetails();
    }
}