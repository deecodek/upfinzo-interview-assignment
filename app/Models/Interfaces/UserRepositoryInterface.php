<?php

declare(strict_types=1);

namespace App\Models\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findByUsername(string $username): ?User;
}
