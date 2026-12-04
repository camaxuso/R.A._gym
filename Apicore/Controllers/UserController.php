<?php
declare(strict_types=1);

namespace Apicore\Controllers;

use Apicore\Core\ForbiddenError;
use Apicore\Core\Security;
use Apicore\Models\User;
use Apicore\Models\UserState;
use Apicore\Models\State;
use Apicore\Schemas\UserSchema;
use Apicore\Schemas\UserStateSchema;
use ValueError;

final class UserController extends BaseController
{
    protected const MODEL_CLASS = User::class;
    protected const SCHEMA = UserSchema::class;

    private const PRIVILEGED_ROLES = ['employee', 'admin'];

    private function isPrivileged(): bool
    {
        return in_array($this->authUser['role'] ?? null, self::PRIVILEGED_ROLES, true);
    }

    public function getAll(?int $page = null, ?int $size = null): array
    {
        if (!$this->isPrivileged()) {
            throw new ForbiddenError('Only employees and admins can list users');
        }
        return parent::getAll($page, $size);
    }

    public function getById(int|string $recordId): ?array
    {
        if (!$this->isPrivileged() && (string) $recordId !== (string) ($this->authUser['sub'] ?? '')) {
            throw new ForbiddenError('You can only read your own account');
        }
        return parent::getById($recordId);
    }

    public function getMe(): ?array
    {
        $id = (int) ($this->authUser['sub'] ?? 0);
        if ($id <= 0) {
            return null;
        }
        return $this->model->getClientDetails($id);
    }

    public function getDetails(int|string $recordId): ?array
    {
        if (!$this->isPrivileged() && (string) $recordId !== (string) ($this->authUser['sub'] ?? '')) {
            throw new ForbiddenError('You can only read your own details');
        }
        return $this->model->getClientDetails((int) $recordId);
    }

    public function getPhoto(int|string $recordId): ?string
    {
        if (!$this->isPrivileged() && (string) $recordId !== (string) ($this->authUser['sub'] ?? '')) {
            throw new ForbiddenError('You can only read your own photo');
        }

        $pdo = $this->model->getPdo();
        $stmt = $pdo->prepare('SELECT p.photo FROM photo p 
                               JOIN user_photo up ON p.id_photo = up.id_photo 
                               WHERE up.id_user = ? LIMIT 1');
        $stmt->execute([$recordId]);
        $result = $stmt->fetchColumn();

        return $result === false ? null : (string) $result;
    }

    public function create(array $data): int
    {
        $requestedRole = $data['role_gym'] ?? 'client';
        if (in_array($requestedRole, self::PRIVILEGED_ROLES, true) && !$this->isPrivileged()) {
            throw new ForbiddenError('Only employees/admins can create privileged users');
        }
        if (!$this->isPrivileged()) {
            $data['role_gym'] = 'client';
        }

        $userId = parent::create($data);

        $pdo = $this->model->getPdo();
        $stmt = $pdo->query("SELECT id_state FROM state WHERE state = 'Active' LIMIT 1");
        $idState = $stmt->fetchColumn();

        if (!$idState) {
            $pdo->exec("INSERT INTO state (state) VALUES ('Active')");
            $idState = $pdo->lastInsertId();
        }

        if ($idState) {
            $pdo->prepare("INSERT INTO user_state (id_user, id_state) VALUES (?, ?)")
                ->execute([$userId, $idState]);
        }

        return $userId;
    }

    public function authorize(int|string $recordId, string $action, ?array $data = null): void
    {
        if (($this->authUser['role'] ?? null) === 'admin') {
            return;
        }
        if (!$this->isPrivileged() && (string) $recordId !== (string) ($this->authUser['sub'] ?? '')) {
            throw new ForbiddenError('You can only modify your own account');
        }
    }

    public function prepare(array $data, int|string|null $recordId = null, bool $partial = false): array
    {
        if (!$partial && $recordId === null && !array_key_exists('role_gym', $data)) {
            $data['role_gym'] = 'client';
        }

        if (array_key_exists('email', $data)) {
            $existing = $this->model->findByEmail((string) $data['email']);
            if ($existing !== null && (string) $existing['id_user'] !== (string) $recordId) {
                throw new ValueError('Email already exists');
            }
        }

        if (isset($data['Password']) && $data['Password'] !== '') {
            $data['password'] = Security::hashPassword($data['Password']);
            unset($data['Password']);
        } elseif ($recordId === null) {
            if (($data['role_gym'] ?? 'client') === 'client') {
                $data['password'] = '-';
            } else {
                throw new ValueError('Password is required for employees/admins');
            }
        } else {
            unset($data['Password']);
        }

        return $data;
    }

    public function beforeDelete(int|string $recordId): void
    {
        $pdo = $this->model->getPdo();
        
        $tablas = [
            'user_state',
            'user_Membership',
            'user_photo',
            'user_card',
            'Payment',
            'reports',
            'Equipment_repair_assigment',
        ];
        
        foreach ($tablas as $tabla) {
            try {
                $pdo->prepare("DELETE FROM $tabla WHERE id_user = ?")->execute([$recordId]);
            } catch (\PDOException $e) {
                // Ignorar si la tabla no existe
            }
        }
    }

    public function updateStatusAndMembership(int|string $userId, array $data): void
    {
        $pdo = $this->model->getPdo();

        // 1. Actualizar Estado
        if (array_key_exists('id_state', $data) && $data['id_state'] !== null && $data['id_state'] !== '') {
            UserStateSchema::validate([
                'id_user' => (int) $userId,
                'id_state' => $data['id_state'],
            ]);
            $pdo->prepare('DELETE FROM user_state WHERE id_user = ?')->execute([$userId]);
            $pdo->prepare('INSERT INTO user_state (id_user, id_state) VALUES (?, ?)')
                ->execute([$userId, (int) $data['id_state']]);
        }

        // 2. Actualizar Membresía
        if (array_key_exists('id_membership', $data)) {
            $pdo->prepare('DELETE FROM user_Membership WHERE id_user = ?')->execute([$userId]);
            
            if (!empty($data['id_membership'])) {
                $pdo->prepare('INSERT INTO user_Membership (id_user, id_membership, date_of_enrollment) VALUES (?, ?, NOW())')
                    ->execute([$userId, (int) $data['id_membership']]);
            }
        }
    }
}