<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = User::where('email', mb_strtolower($data['email']))->first();

        if (! $user || $user->status === 'n' || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['meta' => 'Credencials incorrectes'], 401);
        }

        return response()->json([
            'token' => $user->createToken('api')->plainTextToken,
            'meta' => 'Sessió iniciada correctament',
        ]);
    }

    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['meta' => 'Sessió tancada correctament']);
    }
}
