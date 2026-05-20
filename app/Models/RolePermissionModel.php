<?php
namespace App\Models;

class RolePermissionModel extends CoreModel
{
    protected $table = 'role_permissions';

    public function assign($roleId, $permissionId)
    {
        $sql = "INSERT INTO {$this->table} (role_id, permission_id) VALUES (:role_id, :permission_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':role_id', (int)$roleId, \PDO::PARAM_INT);
        $stmt->bindValue(':permission_id', (int)$permissionId, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function unassign($roleId, $permissionId)
    {
        $sql = "DELETE FROM {$this->table} WHERE role_id = :role_id AND permission_id = :permission_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':role_id', (int)$roleId, \PDO::PARAM_INT);
        $stmt->bindValue(':permission_id', (int)$permissionId, \PDO::PARAM_INT);
        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->rowCount() > 0;
    }

    public function exists($roleId, $permissionId)
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE role_id = :role_id AND permission_id = :permission_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':role_id', (int)$roleId, \PDO::PARAM_INT);
        $stmt->bindValue(':permission_id', (int)$permissionId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC) !== false;
    }

    public function readByRoleId($roleId)
    {
        $sql = "SELECT rp.role_id, rp.permission_id, p.code AS permission_code
                FROM {$this->table} rp
                INNER JOIN permissions p ON p.id = rp.permission_id
                WHERE rp.role_id = :role_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':role_id', (int)$roleId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function readByPermissionId($permissionId)
    {
        $sql = "SELECT rp.role_id, rp.permission_id, r.name AS role_name
                FROM {$this->table} rp
                INNER JOIN roles r ON r.id = rp.role_id
                WHERE rp.permission_id = :permission_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':permission_id', (int)$permissionId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
}
?>
