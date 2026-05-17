<?php
class Category{
    private $conn;
    private $table_name = 'categories';

    public $id;
    public $name;
    public $description;
    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function create(){
        $SQL = "insert into $this->table_name(name, description) values(:name, :description)";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);

        if($stmt->execute()){
            return true;
        }
        return false;
    }
    public function readAll(){
        $SQL = "select * from $this->table_name";
        $stmt = $this->conn->prepare($SQL);
        $stmt->execute();
        return $stmt;
    }
    public function readById($id){
        $SQL = "select * from $this->table_name where id = :id";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt;
    }
    public function update($id){
        $SQL = "update $this->table_name set name = :name, description = :description where id = :id";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':id', $id);

        if($stmt->execute()){
            return true;
        }
        return false;
    }
    public function delete($id){
        $SQL = "delete from $this->table_name where id = :id";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':id', $id);

        if($stmt->execute()){
            return true;
        }
        return false;
    }
}

