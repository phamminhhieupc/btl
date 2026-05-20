<?php
namespace App\Models;

class UserRoleModel extends CoreModel
{
    protected $table = 'user_roles';

    public function assign($userId, $roleId)
    {
        $sql = "INSERT INTO {$this->table} (user_id, role_id) VALUES (:user_id, :role_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', (int)$userId, \PDO::PARAM_INT);
        $stmt->bindValue(':role_id', (int)$roleId, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function unassign($userId, $roleId)
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = :user_id AND role_id = :role_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', (int)$userId, \PDO::PARAM_INT);
        $stmt->bindValue(':role_id', (int)$roleId, \PDO::PARAM_INT);
        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->rowCount() > 0;
    }

    public function exists($userId, $roleId)
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE user_id = :user_id AND role_id = :role_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', (int)$userId, \PDO::PARAM_INT);
        $stmt->bindValue(':role_id', (int)$roleId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC) !== false;
    }

    public function readByUserId($userId)
    {
        $sql = "SELECT ur.user_id, ur.role_id, r.name AS role_name
                FROM {$this->table} ur
                INNER JOIN roles r ON r.id = ur.role_id
                WHERE ur.user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', (int)$userId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function readByRoleId($roleId)
    {
        $sql = "SELECT ur.user_id, ur.role_id, u.username
                FROM {$this->table} ur
                INNER JOIN users u ON u.id = ur.user_id
                WHERE ur.role_id = :role_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':role_id', (int)$roleId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
}
?>
