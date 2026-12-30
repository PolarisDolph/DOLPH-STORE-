<?php

require_once __DIR__ . '/../models/Order.php';

class OrderController
{
    private $order;

    public function __construct($pdo)
    {
        $this->order = new Order($pdo);
    }

    public function create($userId)
    {
        return $this->order->createFromCart($userId);
    }

    public function index($userId)
    {
        return $this->order->getByUser($userId);
    }
}
