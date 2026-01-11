<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // VALIDASI
        $request->validate([
            'no_ktp' => 'required',
            'password' => 'required'
        ]);

        // LOGIN PAKAI no_ktp
        if (!Auth::attempt([
            'no_ktp' => $request->no_ktp,
            'password' => $request->password
        ])) {
            return response()->json([
                'status' => false,
                'message' => 'No KTP atau password salah'
            ], 401);
        }

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            'user' => Auth::user()
        ]);
    }
}
