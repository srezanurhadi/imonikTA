<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    function index()
    {
        return view('auth.login');
    }

    function loginAct(Request $req)
    {
        $user = User::where('username', $req->username)->first();
        if ($user) {
            Auth::loginUsingId($user->id);
            return redirect('/');
        } else {
            return redirect('/auth')->with('fail', 'Password/Username yang anda masukan salah!!');
        }
    }

    function logout()
    {
        Auth::logout();
        return redirect('/auth')->with('success', 'Anda berhasil keluar');
    }

    public function getToken(Request $request)
    {
        $user = User::where('username', $request->username)->first();
        if ($user) {
            $token = $user->createToken('Personal Access Token')->plainTextToken;
            return response()->json([
                'message' => 'Token generated successfully',
                'token' => $token
            ], 200);
        } else {
            return response()->json([
                'message' => 'Invalid username or password'
            ], 401);
        }
    }
}
