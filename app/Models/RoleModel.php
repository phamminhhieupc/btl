<?php
namespace App\Models;

class RoleModel extends CoreModel
{
    protected $table = 'roles';

    public $id;
    public $name;
    public $description;

    public function create()
    {
        $sql = "INSERT INTO {$this->table} (name, description) VALUES (:name, :description)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':name', $this->name);
        $stmt->bindValue(':description', $this->description !== '' ? $this->description : null, $this->description !== '' ? \PDO::PARAM_STR : \PDO::PARAM_NULL);
        return $stmt->execute();
    }

    public function update($id)
    {
        $sql = "UPDATE {$this->table} SET name = :name, description = :description WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':name', $this->name);
        $stmt->bindValue(':description', $this->description !== '' ? $this->description : null, $this->description !== '' ? \PDO::PARAM_STR : \PDO::PARAM_NULL);
        $stmt->bindValue(':id', (int)$id, \PDO::PARAM_INT);
        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->rowCount() > 0;
    }

    public function readByName($name)
    {
        $sql = "SELECT * FROM {$this->table} WHERE name = :name";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':name', $name);
        $stmt->execute();
        return $stmt;
    }

    public function searchByName($name)
    {
        $sql = "SELECT * FROM {$this->table} WHERE name LIKE :name";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':name', '%' . $name . '%');
        $stmt->execute();
        return $stmt;
    }

    public function existsByName($name)
    {
        return $this->readByName($name)->fetch(\PDO::FETCH_ASSOC) !== false;
    }
}
?>
