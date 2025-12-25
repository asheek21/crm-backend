<?php

namespace App\Dtos;

use App\Models\User;

class LoginDto
{
    public function __construct(
        public string $email,
        public string $password,
        public ?User $user = null,
        public ?string $token = null,
    ) {}
}