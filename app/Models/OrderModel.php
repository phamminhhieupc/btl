<?php
namespace App\Models;

class OrderModel extends CoreModel
{
    protected $table = 'orders';

    public $id;
    public $order_code;
    public $customer_id;
    public $created_by;
    public $order_date;
    public $status = 'pending';
    public $subtotal = 0;
    public $discount_amount = 0;
    public $total_amount = 0;
    public $payment_method = 'cash';
    public $payment_status = 'unpaid';
    public $note;

    public function create()
    {
        $sql = "INSERT INTO {$this->table} (order_code, customer_id, created_by, order_date, status, subtotal, discount_amount, total_amount, payment_method, payment_status, note) VALUES (:order_code, :customer_id, :created_by, :order_date, :status, :subtotal, :discount_amount, :total_amount, :payment_method, :payment_status, :note)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':order_code', $this->order_code);
        $stmt->bindValue(':customer_id', $this->customer_id !== null ? (int)$this->customer_id : null, $this->customer_id !== null ? \PDO::PARAM_INT : \PDO::PARAM_NULL);
        $stmt->bindValue(':created_by', (int)$this->created_by, \PDO::PARAM_INT);
        $stmt->bindValue(':order_date', $this->order_date ?: date('Y-m-d H:i:s'));
        $stmt->bindValue(':status', $this->status);
        $stmt->bindValue(':subtotal', (float)$this->subtotal);
        $stmt->bindValue(':discount_amount', (float)$this->discount_amount);
        $stmt->bindValue(':total_amount', (float)$this->total_amount);
        $stmt->bindValue(':payment_method', $this->payment_method);
        $stmt->bindValue(':payment_status', $this->payment_status);
        $stmt->bindValue(':note', $this->note !== '' ? $this->note : null, $this->note !== '' ? \PDO::PARAM_STR : \PDO::PARAM_NULL);
        return $stmt->execute();
    }

    public function update($id)
    {
        $sql = "UPDATE {$this->table} SET customer_id = :customer_id, status = :status, discount_amount = :discount_amount, payment_method = :payment_method, payment_status = :payment_status, note = :note WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':customer_id', $this->customer_id !== null ? (int)$this->customer_id : null, $this->customer_id !== null ? \PDO::PARAM_INT : \PDO::PARAM_NULL);
        $stmt->bindValue(':status', $this->status);
        $stmt->bindValue(':discount_amount', (float)$this->discount_amount);
        $stmt->bindValue(':payment_method', $this->payment_method);
        $stmt->bindValue(':payment_status', $this->payment_status);
        $stmt->bindValue(':note', $this->note !== '' ? $this->note : null, $this->note !== '' ? \PDO::PARAM_STR : \PDO::PARAM_NULL);
        $stmt->bindValue(':id', (int)$id, \PDO::PARAM_INT);

        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->rowCount() > 0;
    }

    public function getLastInsertId()
    {
        return (int)$this->conn->lastInsertId();
    }

    public function readByOrderCode($orderCode)
    {
        $sql = "SELECT * FROM {$this->table} WHERE order_code = :order_code";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':order_code', $orderCode);
        $stmt->execute();
        return $stmt;
    }
}
?>
