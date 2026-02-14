<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Throwable;

class AuthService
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login(string $username, string $password): bool
    {
        try {
            return DB::transaction(function () use ($username, $password) {

                $user = $this->userRepository->findByUsername($username);

                if (! $user) {
                    return false;
                }

                if (! Hash::check($password, $user->password)) {
                    return false;
                }

                Auth::login($user);

                return true;
            });
        } catch (Throwable $e) {
            Log::error('Login failed', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
