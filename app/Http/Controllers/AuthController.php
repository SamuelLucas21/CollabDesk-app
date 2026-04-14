<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{

    public function login(Request $request){
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if(!Auth::attempt($request->only('email','password'))){
            return response()->json('Not Authorized',403);
        }

        $user = $request->user();

        return response()->json([
            'message' => 'Authorized',
            'token' => $user->createToken('ap')->plainTextToken,
            'user' => $request->user(),
        ], 200);
    }

    public function logout(Request $resquest){

        $token =$resquest->user()
                            ->currentAccessToken()
                                ->delete();

        /*
        Preciso analisar o porque o delete() não contém
        mais na documentação da Laravel para o método que retorna no token atual,
        mesmo com o meu intellisense acusando que não existe,
         o servidor sobe e o método retorna true
        */

        return response()->json([
            'message' => 'Logged out',
            'token' =>$token
        ], 200);
    }

    public function me(Request $request)
    {
        return response()->json($request->user(), 200);
    }

    public function register(Request $request){

        Log::info('Raw request data:', $request->all());

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('ap')->plainTextToken;

        return response()->json([
            'message' => 'User registered',
            'token' => $token,
            'user' => $user,
        ], 201);
    }
}
