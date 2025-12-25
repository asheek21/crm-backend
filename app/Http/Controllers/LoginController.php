<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\LoginService;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(LoginRequest $request, LoginService $loginService)
    {
        $user = $loginService->loginUser($request->only('email', 'password'));
        if(! $user) {
            return errorResponse('Invalid Credentials', [
                'email' => 'Invalid Credentials'
            ]);
        }

        return loginSuccessResponse($user);
    }
}
