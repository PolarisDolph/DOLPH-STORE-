<?php

require_once __DIR__ . '/../models/Category.php';

class CategoryController
{
    private $category;

    public function __construct($pdo)
    {
        $this->category = new Category($pdo);
    }

    public function index()
    {
        return $this->category->getAll();
    }
}
