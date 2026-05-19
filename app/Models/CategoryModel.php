<?php
namespace App\Models;
class CategoryModel extends CoreModel{
    protected $table = 'categories';

    public $id;
    public $name;
    public $description;

    public function create(){
        $SQL = "insert into $this->table(name, description) values(:name, :description)";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    public function update($id){
        $SQL = "update $this->table set name = :name, description = :description where id = :id";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    public function readByName($name){
        $SQL = "select * from $this->table where name like :name";
        $stmt = $this->conn->prepare($SQL);
        $name = "%$name%";
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        return $stmt;
    }
}
?>
