<?php 
namespace App\Models;
use App\Models\CoreModel;
class CustomerModel extends CoreModel{
    protected $table = 'customers';
    public $id;
    public $full_name;
    public $phone;
    public $email;
    public $address;
    public $created_at;
    public function create(){
        $SQL = "insert into $this->table(full_name, phone, email, address) values(:full_name, :phone, :email, :address)";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':full_name', $this->full_name);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':address', $this->address);

        if($stmt->execute()){
            return true;
        }
        return false;
    }
    public function update($id){
        $SQL = "update $this->table set full_name = :full_name, phone = :phone, email = :email, address = :address where id = :id";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':full_name', $this->full_name);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);

        if(!$stmt->execute()){
            return false;
        }
        return $stmt->rowCount() > 0;
    }
    public function readByName($full_name){
        $SQL = "select * from $this->table where full_name like :full_name";
        $stmt = $this->conn->prepare($SQL);
        $full_name = "%$full_name%";
        $stmt->bindParam(':full_name', $full_name);
        $stmt->execute();
        return $stmt;
    }
    public function readByEmail($email){
        $SQL = "select * from $this->table where email like :email";
        $stmt = $this->conn->prepare($SQL);
        $email = "%$email%";
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt;
    }
    public function readByPhone($phone){
        $SQL = "select * from $this->table where phone like :phone";
        $stmt = $this->conn->prepare($SQL);
        $phone = "%$phone%";
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        return $stmt;
    }
    public function existsByEmail($email){
        $SQL = "select * from $this->table where email = :email";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    public function existsByPhone($phone){
        $SQL = "select * from $this->table where phone = :phone";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
}
