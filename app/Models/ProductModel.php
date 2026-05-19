<?php
namespace App\Models;
class ProductModel extends CoreModel{
    protected $table = 'products';

    public $id;
    public $sku;
    public $name;
    public $category_id;
    public $brand;
    public $model;
    public $power_w;
    public $wind_levels;
    public $stock_qty;
    public $image_url;
    public $status;
    public $price;
    public $cost_price;
    public $created_at;
    public $updated_at;

    public function create(){
        $SQL = "insert into $this->table(sku, name, category_id, brand, model, power_w, wind_levels, stock_qty, image_url, status, price, cost_price) values(:sku, :name, :category_id, :brand, :model, :power_w, :wind_levels, :stock_qty, :image_url, :status, :price, :cost_price)";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':sku', $this->sku);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':category_id', $this->category_id);
        $stmt->bindParam(':brand', $this->brand);
        $stmt->bindParam(':model', $this->model);
        $stmt->bindParam(':power_w', $this->power_w);
        $stmt->bindParam(':wind_levels', $this->wind_levels);
        $stmt->bindParam(':stock_qty', $this->stock_qty);
        $stmt->bindParam(':image_url', $this->image_url);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':cost_price', $this->cost_price);

        if($stmt->execute()){
            return true;
        }
        return false;
    }
    public function update($id){
        $SQL = "update $this->table set sku = :sku, name = :name, category_id = :category_id, brand = :brand, model = :model, power_w = :power_w, wind_levels = :wind_levels, stock_qty = :stock_qty, image_url = :image_url, status = :status, price = :price, cost_price = :cost_price where id = :id";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':sku', $this->sku);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':category_id', $this->category_id);
        $stmt->bindParam(':brand', $this->brand);
        $stmt->bindParam(':model', $this->model);
        $stmt->bindParam(':power_w', $this->power_w);
        $stmt->bindParam(':wind_levels', $this->wind_levels);
        $stmt->bindParam(':stock_qty', $this->stock_qty);
        $stmt->bindParam(':image_url', $this->image_url);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':cost_price', $this->cost_price);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);

        if(!$stmt->execute()){
            return false;
        }
        return $stmt->rowCount() > 0;
    }
    public function readByName($name){
        $SQL = "select * from $this->table where name like :name";
        $stmt = $this->conn->prepare($SQL);
        $name = "%$name%";
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        return $stmt;
    }
    public function readByCategoryId($category_id){
        $SQL = "select * from $this->table where category_id = :category_id";
        $stmt = $this->conn->prepare($SQL);
        $stmt->bindParam(':category_id', $category_id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

}
