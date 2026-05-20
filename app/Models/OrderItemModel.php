<?php
namespace App\Models;

class OrderItemModel extends CoreModel
{
    protected $table = 'order_items';

    public function createMany($orderId, $items)
    {
        $sql = "INSERT INTO {$this->table} (order_id, product_id, quantity, unit_price, discount_amount, line_total) VALUES (:order_id, :product_id, :quantity, :unit_price, :discount_amount, :line_total)";
        $stmt = $this->conn->prepare($sql);

        foreach ($items as $item) {
            $stmt->bindValue(':order_id', (int)$orderId, \PDO::PARAM_INT);
            $stmt->bindValue(':product_id', (int)$item['product_id'], \PDO::PARAM_INT);
            $stmt->bindValue(':quantity', (int)$item['quantity'], \PDO::PARAM_INT);
            $stmt->bindValue(':unit_price', (float)$item['unit_price']);
            $stmt->bindValue(':discount_amount', (float)$item['discount_amount']);
            $stmt->bindValue(':line_total', (float)$item['line_total']);

            if (!$stmt->execute()) {
                return false;
            }
        }

        return true;
    }

    public function readByOrderId($orderId)
    {
        $sql = "SELECT * FROM {$this->table} WHERE order_id = :order_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':order_id', (int)$orderId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
}
?>
