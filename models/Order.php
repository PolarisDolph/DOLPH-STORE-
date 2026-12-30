<?php

class Order
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    public function createFromCart($userId)
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                "SELECT carts.id
                 FROM carts
                 WHERE carts.user_id = :user_id
                 FOR UPDATE"
            );
            $stmt->execute(['user_id' => $userId]);
            $cart = $stmt->fetch();

            if (!$cart) {
                throw new Exception("Cart is empty");
            }

            $stmt = $this->db->prepare(
                "SELECT products.id, products.price, products.stock,
                        cart_items.quantity
                 FROM cart_items
                 JOIN products ON products.id = cart_items.product_id
                 WHERE cart_items.cart_id = :cart_id
                 FOR UPDATE"
            );
            $stmt->execute(['cart_id' => $cart['id']]);
            $items = $stmt->fetchAll();

            if (empty($items)) {
                throw new Exception("Cart is empty");
            }

            $total = 0;

            foreach ($items as $item) {
                if ($item['stock'] < $item['quantity']) {
                    throw new Exception("Insufficient stock");
                }

                $total += $item['price'] * $item['quantity'];
            }

            $stmt = $this->db->prepare(
                "INSERT INTO orders (user_id, total_amount)
                 VALUES (:user_id, :total)"
            );
            $stmt->execute([
                'user_id' => $userId,
                'total' => $total
            ]);

            $orderId = $this->db->lastInsertId();

            foreach ($items as $item) {
                $stmt = $this->db->prepare(
                    "INSERT INTO order_items
                     (order_id, product_id, quantity, unit_price)
                     VALUES (:order_id, :product_id, :quantity, :price)"
                );

                $stmt->execute([
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);

                $stmt = $this->db->prepare(
                    "UPDATE products
                     SET stock = stock - :quantity
                     WHERE id = :product_id"
                );

                $stmt->execute([
                    'quantity' => $item['quantity'],
                    'product_id' => $item['id']
                ]);
            }

            $stmt = $this->db->prepare(
                "DELETE FROM cart_items WHERE cart_id = :cart_id"
            );
            $stmt->execute(['cart_id' => $cart['id']]);

            $this->db->commit();

            return [
                'order_id' => $orderId,
                'total_amount' => $total
            ];

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function getByUser($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM orders
             WHERE user_id = :user_id
             ORDER BY created_at DESC"
        );

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }
}
