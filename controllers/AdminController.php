<?php

require_once __DIR__ . '/../models/Admin.php';

class AdminController
{
    private $admin;

    public function __construct($pdo)
    {
        $this->admin = new Admin($pdo);
    }

    public function addProduct($data)
    {
        return $this->admin->addProduct($data);
    }

    public function updateProduct($id, $data)
    {
        return $this->admin->updateProduct($id, $data);
    }

    public function deleteProduct($id)
    {
        return $this->admin->deleteProduct($id);
    }
}
