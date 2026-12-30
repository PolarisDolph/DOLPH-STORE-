<?php

require_once __DIR__ . '/../models/Cart.php';

class CartController
{
    private $cart;

    public function __construct($pdo)
    {
        $this->cart = new Cart($pdo);
    }

    public function index($userId)
    {
        return $this->cart->getItems($userId);
    }

    public function add($userId, $productId, $quantity)
    {
        return $this->cart->addItem($userId, $productId, $quantity);
    }

    public function remove($userId, $productId)
    {
        return $this->cart->removeItem($userId, $productId);
    }
}
