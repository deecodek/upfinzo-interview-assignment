<?php

declare(strict_types=1);

namespace App\Models\Repositories;

use App\Models\Interfaces\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User;
    }

    public function findByUsername(string $username): ?User
    {
        return $this->userModel->where('username', $username)->first();
    }
}
