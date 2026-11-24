<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Models\User\User;

class AuthController
{

    public function login(Request $request)
    {
        $switch = $request->input('switch');
        try {
            $switch = $request->input('switch');

            return DB::transaction(function () use ($request, $switch) {

                // 0. Validate
                $validator = Validator::make($request->all(), [
                    'usr_email' => 'required|string',
                    'usr_password' => 'required|string',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 422);
                }

                // Login
                $user = User::where('usr_email', $request->usr_email)
                            ->when(
                                $switch == 'admin',
                                fn ($query) => $query->where('usr_role', 'admin'),
                                fn ($query) => $query->where('usr_role', '!=', 'admin')
                            )
                            ->first();

                if (!$user || !Hash::check($request->usr_password, $user->usr_password)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Invalid email or password'
                    ], 401);
                }

                $token = $user->createToken('admin-login')->plainTextToken;
                
                Log::info($token);

                return response()->json([
                    'status' => true,
                    'message' => 'Login successful',
                    'token' => $token,
                    'user' => $user,
                ]);
            });

        } 
        catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
            
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'status' => true,
                'message' => 'Logout successful',
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
