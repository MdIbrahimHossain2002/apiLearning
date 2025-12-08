<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use function Symfony\Component\String\b;

class UserController extends Controller
{
    //
    public function logIn(Request $request)
    {
        // return "Login API is called";
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return ['message' => 'Invalid credentials not match'];
        }
        $success['token'] = $user->createToken('MyApp')->plainTextToken;
        $user['name'] = $user->name;
        return ['success' => $success, 'user' => $user, 'message' => 'User registered successfully'];
    }
    public function singUp(Request $request)
    {
        // return "Register API is called";
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        $success['token'] = $user->createToken('MyApp')->plainTextToken;
        $user['name'] = $user->name;
        return ['success' => $success, 'user' => $user, 'message' => 'User registered successfully'];
    }
    public function new(Request $request)
    {
        return "New API is called";
    }
}
