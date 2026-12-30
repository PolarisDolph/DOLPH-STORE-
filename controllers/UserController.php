<?php

require_once __DIR__ . '/../models/User.php';

class UserController
{
    private $user;

    public function __construct($pdo)
    {
        $this->user = new User($pdo);
    }

    public function register($name, $email, $password)
    {
        if ($this->user->findByEmail($email)) {
            return ['error' => 'Email already registered'];
        }

        $this->user->create($name, $email, $password);

        return ['message' => 'Registration successful'];
    }

    public function login($email, $password)
    {
        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return ['error' => 'Invalid email or password'];
        }

        return [
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'name' => $user['full_name'],
                'email' => $user['email'],
		'role' => $user['role']
            ]
        ];
    }
}
