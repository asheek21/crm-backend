<?php

namespace App\Services;

use App\Actions\CreateUserTokenAction;
use App\Actions\FindUserAction;
use App\Actions\ValidateUserAction;
use App\Dtos\LoginDto;
use Illuminate\Support\Facades\Pipeline;

class LoginService
{
    public function loginUser(array $credentials)
    {
        $loginDto = new LoginDto(
            email: $credentials['email'],
            password: $credentials['password']
        );

        return Pipeline::send($loginDto)
        ->through([
            ValidateUserAction::class,
            FindUserAction::class,
            CreateUserTokenAction::class
        ])
        ->via('execute')
        ->then(function($loginDto) {
            return [
                'token' => $loginDto->token,
                'user' => $loginDto->user
            ];
        });
    }
}