<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function loginWithUid(Request $request)
    {
        $uid = preg_replace('/\s+/', '', $request->uid);

        \Log::info("UID dari request:", [$request->uid, $uid]);

        $user = User::where('uid', $uid)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'UID tidak ditemukan',
                'uid_dikirim' => $request->uid,
                'uid_bersih' => $uid
            ], 404);
        }

        Auth::login($user); // simpan session

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'redirect' => route('info.profile'), // ganti sesuai halaman dashboard-mu
            'user' => $user
        ]);
    }
}
