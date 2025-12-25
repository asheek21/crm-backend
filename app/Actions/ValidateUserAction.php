<?php

namespace App\Actions;

use App\Dtos\LoginDto;
use App\Models\User;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class ValidateUserAction
{
    public function execute(LoginDto $loginDto, Closure $next)
    {
        $user = User::where('email', $loginDto->email)->first();

        if (! $user || ! Hash::check($loginDto->password, $user->password)) {
            return false;
        }

        return $next($loginDto);
    }
}