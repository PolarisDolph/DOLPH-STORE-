<?php

class Admin
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    public function addProduct($data)
    {
        $sql = "INSERT INTO products
                (category_id, name, description, price, image, stock)
                VALUES
                (:category_id, :name, :description, :price, :image, :stock)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'category_id' => $data['category_id'] ?: null,
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'image' => $data['image'],
            'stock' => $data['stock']
        ]);
    }

    public function updateProduct($id, $data)
    {
        $sql = "UPDATE products SET
                category_id = :category_id,
                name = :name,
                description = :description,
                price = :price,
                image = :image,
                stock = :stock
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'category_id' => $data['category_id'] ?: null,
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'image' => $data['image'],
            'stock' => $data['stock'],
            'id' => $id
        ]);
    }

    public function deleteProduct($id)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM products WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }
}
