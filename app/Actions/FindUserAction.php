<?php

namespace App\Actions;

use App\Dtos\LoginDto;
use App\Models\User;
use Closure;

class FindUserAction
{
    public function execute(LoginDto $loginDto, Closure $next)
    {
        $loginDto->user = User::where('email', $loginDto->email)
        ->select([
            'id',
            'email' ,
            'name'
        ])->first();

        return $next($loginDto);
    }
}