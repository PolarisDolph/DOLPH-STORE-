<?php

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private $product;

    public function __construct($pdo)
    {
        $this->product = new Product($pdo);
    }

    public function index()
    {
        return $this->product->getAll();
    }

    public function show($id)
    {
        return $this->product->getById($id);
    }
}
