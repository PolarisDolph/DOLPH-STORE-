<?php

class Cart
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    public function getOrCreate($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT id FROM carts WHERE user_id = :user_id"
        );
        $stmt->execute(['user_id' => $userId]);

        $cart = $stmt->fetch();

        if ($cart) {
            return $cart['id'];
        }

        $stmt = $this->db->prepare(
            "INSERT INTO carts (user_id) VALUES (:user_id)"
        );
        $stmt->execute(['user_id' => $userId]);

        return $this->db->lastInsertId();
    }

    public function getItems($userId)
    {
        $cartId = $this->getOrCreate($userId);

        $stmt = $this->db->prepare(
            "SELECT products.id, products.name, products.price,
                    products.image, cart_items.quantity
             FROM cart_items
             JOIN products ON cart_items.product_id = products.id
             WHERE cart_items.cart_id = :cart_id"
        );

        $stmt->execute(['cart_id' => $cartId]);

        return $stmt->fetchAll();
    }

    public function addItem($userId, $productId, $quantity)
    {
        $cartId = $this->getOrCreate($userId);

        $stmt = $this->db->prepare(
            "INSERT INTO cart_items (cart_id, product_id, quantity)
             VALUES (:cart_id, :product_id, :quantity)
             ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)"
        );

        return $stmt->execute([
            'cart_id' => $cartId,
            'product_id' => $productId,
            'quantity' => $quantity
        ]);
    }

    public function removeItem($userId, $productId)
    {
        $cartId = $this->getOrCreate($userId);

        $stmt = $this->db->prepare(
            "DELETE FROM cart_items
             WHERE cart_id = :cart_id AND product_id = :product_id"
        );

        return $stmt->execute([
            'cart_id' => $cartId,
            'product_id' => $productId
        ]);
    }
}
