<?php

namespace App\Http\Controllers;

use App\Jobs\sendMailOnLogin;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }
    public function register()
    {
        return view('register');
    }
    public function storeRegister(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'password'=> 'required|string|min:8|confirmed'
            ]);
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password'])
            ]);
            return response()->json([
                'status' => 'success',
                'message' => 'User registered successfully',
                'data' => $user
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
            //throw $th;
        }
    }
    public function storeLogin(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string|min:8'
            ]);
            // $user = User::where('email', $validated['email'])->first();
  
            // if(!$user || !Hash::check($validated['password'], $user->password)) {
            //     return response()->json([
            //         'status' => 'error',
            //         'message' => 'Invalid email or password'
            //     ], 401);
            // }
            if(Auth::attempt($validated)) {
                $user = Auth::user();
                sendMailOnLogin::dispatch($user);
                // return view('dashboard', compact('user'));
                return response()->json([
                    'status' => 'success',
                    'message' => 'User logged in successfully',
                    'data' => $user
                ], 200);
            }
            else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid email or password'
                ], 401);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login-view');
    }
}
