<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\Equipment;
use Apicore\Schemas\EquipmentSchema;

final class EquipmentController extends BaseController
{
    protected const MODEL_CLASS = Equipment::class;
    protected const SCHEMA = EquipmentSchema::class;

    public function getAll(?int $page = null, ?int $size = null): array
    {
        return $this->model->getAllWithDetails();
    }

    // Forzar a que los datos se guarden correctamente sin importar si son iguales
    public function update(int|string $recordId, array $data): string
    {
        $this->authorize($recordId, 'update', $data);
        $this->validate($data, true); // true para que permita actualizaciones parciales
        
        $result = $this->model->update($recordId, $this->prepare($data, $recordId, true));
        
        // Si el modelo dice "UNCHANGED" pero venía el estado, forzamos el update
        if ($result === self::UNCHANGED && isset($data['id_Equipmentstate'])) {
            // Forzamos un update manual
            $pdo = $this->model->getPdo();
            $stmt = $pdo->prepare("UPDATE equipment SET id_Equipmentstate = ?, location = ? WHERE id_equipment = ?");
            $stmt->execute([$data['id_Equipmentstate'], $data['location'], $recordId]);
            return self::UPDATED;
        }
        
        return $result;
    }
}