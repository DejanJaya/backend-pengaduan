<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|same:confirmed_password',
            'role' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()->all()]);
        }

        //create user
        $user = User::create([
            'name' => $request->name,
            'role' => $request->role,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $input['id'] = $user->id;
        $input['name'] = $user->name;
        $input['email'] = $user->email;
        $input['role'] = $user->role;
        $input['rt_id'] = $user->rt_id;
        $input['token'] = JWTAuth::fromUser($user);

        return response()->json($input);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['errors' => ['Email atau password salah !']]);
        }

        $user = Auth::user();

        $input['id'] = $user->id;
        $input['name'] = $user->name;
        $input['email'] = $user->email;
        $input['role'] = $user->role;
        $input['rt_id'] = $user->rt_id;
        $input['token'] = $token;

        return response()->json($input);
    }

    public function me()
    {
        return response()->json(auth()->user());
    }

    public function logout()
    {
        //  auth()->logout();

        // return response()->json(['message' => 'Successfully logged out']);

        JWTAuth::invalidate(JWTAuth::getToken());
        return response()->json(['message' => 'Logged out']);
    }
}
