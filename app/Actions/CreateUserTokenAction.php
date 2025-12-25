<?php

namespace App\Actions;

use App\Dtos\LoginDto;
use Closure;

class CreateUserTokenAction
{
    public function execute(LoginDto $loginDto, Closure $next)
    {
        $loginDto->token = $loginDto->user->createToken('auth')->plainTextToken;

        return $next($loginDto);
    }
}