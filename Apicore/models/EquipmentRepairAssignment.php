<?php
declare(strict_types=1);

namespace Apicore\Models;

final class EquipmentRepairAssignment extends BaseModel
{
    protected const TABLE_NAME = 'Equipment_repair_assigment';
    protected const ID_COLUMN = 'id_repair_assignment';
    protected const COLUMNS = [
        'id_equipment', 
        'id_user', 
        'description', 
        'date_start', 
        'date_end'
    ];

    /**
     * Devuelve las asignaciones con el nombre del técnico y el modelo de la máquina.
     */
    public function getAllWithDetails(): array
    {
        $sql = 'SELECT ra.id_repair_assignment, ra.id_equipment, ra.id_user,
                       ra.description, ra.date_start, ra.date_end,
                       CONCAT(u.name, " ", u.LastnameP, " ", COALESCE(u.LastnameM, "")) AS technician_name,
                       u.role_gym AS technician_role,
                       m.name AS model_name,
                       e.location AS location
                FROM Equipment_repair_assigment ra
                JOIN usergym u ON u.id_user = ra.id_user
                JOIN equipment e ON e.id_equipment = ra.id_equipment
                JOIN Equipment_model m ON m.id_model = e.id_model
                ORDER BY ra.date_start DESC';

        $statement = $this->pdo->query($sql);
        return $statement->fetchAll();
    }
}