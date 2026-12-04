<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Models\Photo;
use Apicore\Models\UserPhoto;

final class PhotoController extends BaseController
{
    protected const MODEL_CLASS = Photo::class;
    protected const SCHEMA = null; 

    public function uploadForUser(int $userId, string $base64Image): int
    {
        // Limpiamos el string base64
        if (str_contains($base64Image, ',')) {
            $base64Image = explode(',', $base64Image)[1];
        }

        // 1. Guardar la foto en la tabla photo
        $photoId = $this->model->create(['photo' => $base64Image]);

        // 2. Vincular la foto al usuario usando PDO directo (a prueba de fallos)
        $pdo = $this->model->getPdo();
        
        // Borramos la relación anterior si existía
        $pdo->prepare('DELETE FROM user_photo WHERE id_user = ?')->execute([$userId]);
        
        // Insertamos la nueva relación
        $stmt = $pdo->prepare('INSERT INTO user_photo (id_user, id_photo) VALUES (?, ?)');
        $stmt->execute([$userId, $photoId]);

        return $photoId;
    }
}