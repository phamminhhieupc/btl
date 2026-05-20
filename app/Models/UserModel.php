<?php
namespace App\Models;

class UserModel extends CoreModel
{
    protected $table = 'users';

    public $id;
    public $username;
    public $email;
    public $password_hash;
    public $full_name;
    public $phone;
    public $status = 'active';
    public $created_at;
    public $updated_at;

    public function create()
    {
        $sql = "INSERT INTO {$this->table} (username, email, password_hash, full_name, phone, status) VALUES (:username, :email, :password_hash, :full_name, :phone, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':username', $this->username);
        $stmt->bindValue(':email', $this->email);
        $stmt->bindValue(':password_hash', $this->password_hash);
        $stmt->bindValue(':full_name', $this->full_name);
        $stmt->bindValue(':phone', $this->phone !== '' ? $this->phone : null, $this->phone !== '' ? \PDO::PARAM_STR : \PDO::PARAM_NULL);
        $stmt->bindValue(':status', $this->status ?: 'active');
        return $stmt->execute();
    }

    public function update($id)
    {
        $sql = "UPDATE {$this->table} SET username = :username, email = :email, full_name = :full_name, phone = :phone, status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':username', $this->username);
        $stmt->bindValue(':email', $this->email);
        $stmt->bindValue(':full_name', $this->full_name);
        $stmt->bindValue(':phone', $this->phone !== '' ? $this->phone : null, $this->phone !== '' ? \PDO::PARAM_STR : \PDO::PARAM_NULL);
        $stmt->bindValue(':status', $this->status ?: 'active');
        $stmt->bindValue(':id', (int)$id, \PDO::PARAM_INT);

        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->rowCount() > 0;
    }

    public function updatePassword($id, $passwordHash)
    {
        $sql = "UPDATE {$this->table} SET password_hash = :password_hash WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':password_hash', $passwordHash);
        $stmt->bindValue(':id', (int)$id, \PDO::PARAM_INT);

        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->rowCount() > 0;
    }

    public function readByUsername($username)
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':username', $username);
        $stmt->execute();
        return $stmt;
    }

    public function readByEmail($email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        return $stmt;
    }

    public function readByLogin($login)
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = :login OR email = :login LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':login', $login);
        $stmt->execute();
        return $stmt;
    }

    public function readActiveByLogin($login)
    {
        $sql = "SELECT * FROM {$this->table} WHERE (username = :login OR email = :login) AND status = 'active' LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':login', $login);
        $stmt->execute();
        return $stmt;
    }

    public function existsByUsername($username)
    {
        return $this->readByUsername($username)->fetch(\PDO::FETCH_ASSOC) !== false;
    }

    public function existsByEmail($email)
    {
        return $this->readByEmail($email)->fetch(\PDO::FETCH_ASSOC) !== false;
    }

    public function getPermissions($userId)
    {
        $sql = "SELECT DISTINCT p.code
                FROM user_roles ur
                INNER JOIN role_permissions rp ON rp.role_id = ur.role_id
                INNER JOIN permissions p ON p.id = rp.permission_id
                WHERE ur.user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', (int)$userId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function hasPermission($userId, $permissionCode)
    {
        $sql = "SELECT 1
                FROM user_roles ur
                INNER JOIN role_permissions rp ON rp.role_id = ur.role_id
                INNER JOIN permissions p ON p.id = rp.permission_id
                WHERE ur.user_id = :user_id AND p.code = :permission_code
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', (int)$userId, \PDO::PARAM_INT);
        $stmt->bindValue(':permission_code', $permissionCode);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC) !== false;
    }
}
?>
