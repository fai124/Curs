<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function user_register(RegisterUserRequest $request)
    {
        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->phone = $request->phone;
        $user->role = 'worker';
        $user->is_active = true;
        $user->save();

        return ['token' => $user->createToken('api')->plainTextToken];
    }

    public function user_login(AuthUserRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Login failed'], 401);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        return ['token' => $user->createToken('api')->plainTextToken];
    }

    public function user_logout(Request $request)
    {
        if ($request->user()->currentAccessToken() === null) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->user()->currentAccessToken()->delete();

        return ['message' => 'ok'];
    }

    public function user_info(Request $request)
    {
        return $request->user()->load(['brigade.constructionObjects']);
    }

    public function create()
    {
        //
    }

    public function edit(User $user)
    {
        //
    }
}
