<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginUserRequest;
use App\Http\Requests\Api\RegisterUserRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponses;

    public function register(RegisterUserRequest $request)
    {
        $validatedData = $request->only('name', 'email', 'password');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = Auth::guard('api')->login($user);
        return $this->ok('User registered successfully', $this->formatToken($token));
    }

    public function login(LoginUserRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return $this->error('Invalid credentials',404);
        }

        return $this->ok('Login successful', $this->formatToken($token));
    }

    public function me()
    {
        return $this->ok('User retrieved', Auth::guard('api')->user());
    }

    public function formatToken(string $token)
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60
        ];
    }

    public function refresh()
    {
        $token = Auth::guard('api')->refresh();
        return $this->ok('Token refreshed', $this->formatToken($token));
    }

    public function logout()
    {
        Auth::guard('api')->logout();
        return $this->ok('Successfully logged out',null);
    }
}
