<?php
namespace App\Models;

class PermissionModel extends CoreModel
{
    protected $table = 'permissions';

    public $id;
    public $code;
    public $description;

    public function create()
    {
        $sql = "INSERT INTO {$this->table} (code, description) VALUES (:code, :description)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':code', $this->code);
        $stmt->bindValue(':description', $this->description !== '' ? $this->description : null, $this->description !== '' ? \PDO::PARAM_STR : \PDO::PARAM_NULL);
        return $stmt->execute();
    }

    public function update($id)
    {
        $sql = "UPDATE {$this->table} SET code = :code, description = :description WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':code', $this->code);
        $stmt->bindValue(':description', $this->description !== '' ? $this->description : null, $this->description !== '' ? \PDO::PARAM_STR : \PDO::PARAM_NULL);
        $stmt->bindValue(':id', (int)$id, \PDO::PARAM_INT);
        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->rowCount() > 0;
    }

    public function readByCode($code)
    {
        $sql = "SELECT * FROM {$this->table} WHERE code = :code";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':code', $code);
        $stmt->execute();
        return $stmt;
    }

    public function searchByCode($code)
    {
        $sql = "SELECT * FROM {$this->table} WHERE code LIKE :code";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':code', '%' . $code . '%');
        $stmt->execute();
        return $stmt;
    }

    public function existsByCode($code)
    {
        return $this->readByCode($code)->fetch(\PDO::FETCH_ASSOC) !== false;
    }
}
?>
