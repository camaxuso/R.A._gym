<?php
declare(strict_types=1);

namespace Apicore\Models;

final class Equipment extends BaseModel
{
    protected const TABLE_NAME = 'equipment';
    protected const ID_COLUMN = 'id_equipment';
    protected const COLUMNS = ['id_model', 'id_Equipmentstate', 'location'];

    /**
     * Devuelve las máquinas con el nombre de su modelo y su estado actual.
     * Se usa para la vista de maquinas.php en el frontend.
     */
    public function getAllWithDetails(): array
    {
        $sql = 'SELECT e.id_equipment, e.location, 
                       m.name AS model_name, 
                       s.state AS current_state, 
                       s.reason, 
                       s.state_date
                FROM equipment e
                LEFT JOIN Equipment_model m ON e.id_model = m.id_model
                LEFT JOIN Equipment_state s ON e.id_Equipmentstate = s.id_Equipmentstate';
        
        $statement = $this->pdo->query($sql);
        return $statement->fetchAll();
    }
}