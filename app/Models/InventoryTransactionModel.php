<?php
namespace App\Models;

class InventoryTransactionModel extends CoreModel
{
    protected $table = 'inventory_transactions';

    public function create($productId, $type, $quantity, $createdBy, $refType = 'manual', $refId = null, $note = null)
    {
        $sql = "INSERT INTO {$this->table} (product_id, type, quantity, ref_type, ref_id, created_by, note) VALUES (:product_id, :type, :quantity, :ref_type, :ref_id, :created_by, :note)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':product_id', (int)$productId, \PDO::PARAM_INT);
        $stmt->bindValue(':type', $type);
        $stmt->bindValue(':quantity', (int)$quantity, \PDO::PARAM_INT);
        $stmt->bindValue(':ref_type', $refType);
        $stmt->bindValue(':ref_id', $refId !== null ? (int)$refId : null, $refId !== null ? \PDO::PARAM_INT : \PDO::PARAM_NULL);
        $stmt->bindValue(':created_by', (int)$createdBy, \PDO::PARAM_INT);
        $stmt->bindValue(':note', $note, $note !== null ? \PDO::PARAM_STR : \PDO::PARAM_NULL);
        return $stmt->execute();
    }
}
?>
