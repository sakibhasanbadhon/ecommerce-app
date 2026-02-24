<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\PersonalAccessToken;
use App\Models\User;
use Illuminate\Support\Facades\Log;

Route::post('/verify-token', function (Request $request) {
    Log::info('Token verification request', ['token' => substr($request->token, 0, 10) . '...']);
    
    $token = $request->input('token');
    
    if (!$token) {
        return response()->json(['valid' => false, 'message' => 'No token provided'], 400);
    }
    
    $personalAccessToken = PersonalAccessToken::findToken($token);
    
    if ($personalAccessToken) {
        $user = $personalAccessToken->tokenable;
        
        Log::info('Token valid for user', ['email' => $user->email]);
        
        return response()->json([
            'valid' => true,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->name
            ]
        ]);
    }
    
    Log::warning('Invalid token attempt');
    
    return response()->json([
        'valid' => false,
        'message' => 'Invalid token'
    ], 401);
});

Route::post('/user-by-email', function (Request $request) {
    $user = User::where('email', $request->email)->first();
    
    if ($user) {
        return response()->json([
            'exists' => true,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->name
            ]
        ]);
    }
    
    return response()->json(['exists' => false], 404);
});