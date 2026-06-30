<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|min:6'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Validation Error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = User::where("email", $request->email)->first();
            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    "success" => false,
                    "message" => "Invalid Credentials/Email dan Password Salah",
                ], 401); //unauthorized
            }
            $user->tokens()->delete();

            $token = $user->createToken("api-token")->plainTextToken;
            return response()->json([
                "success" => true,
                "message" => "Login Succes",
                "token" => $token,
                "data" => $user,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'false',
                'message' => 'Internal Server Error!!',
                'error' => $th->getMessage()
            ]);
        }
    }
}
