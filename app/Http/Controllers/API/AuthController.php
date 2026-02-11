<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redis; 
use App\Models\User;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    
    public function checkEmail(Request $request){
        $email = User::where('email', $request->email)->exists();

        if($email){
            return response()->json([
                'success' => false, 
                'message' => 'Email est deja exist'
            ], 401);
        }
        return response()->json([
            'success' => true,
            'message' => 'success'
        ], 201);
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'user_name' => $request->user_name,
            'avatar' => $request->avatar,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'is_active' => true,
        ]);

        $token = JWTAuth::fromUser($user);

        $this->storeSessionInRedis($user->id, $token);

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully',
            'user' => new UserResource($user),
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            JWTAuth::invalidate($token);
            return response()->json(['message' => 'Your account is deactivated'], 403);
        }

        $this->storeSessionInRedis($user->id, $token);

        return response()->json([
            'user' => new UserResource($user),
            'token' => $token,
        ]);
    }

    public function user(Request $request)
    {
        return new UserResource($request->user());
    }


    public function logout()
    {
        $user = Auth::user(); 
        $token = JWTAuth::getToken();
        
        $this->removeSessionFromRedis($user->id, $token);
        
        JWTAuth::invalidate($token);
        
        return response()->json(['message' => 'Logged out']);
    }


    public function refresh()
    {
        $user = Auth::user(); 
        $oldToken = JWTAuth::getToken();
        $newToken = JWTAuth::refresh($oldToken);
        
        $this->removeSessionFromRedis($user->id, $oldToken);
        $this->storeSessionInRedis($user->id, $newToken);

        return response()->json([
            'token' => $newToken,
        ]);
    }


    public function deactivate(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid password'], 401);
        }

        $user->update(['is_active' => false]);

        $token = JWTAuth::getToken(); 
        
        $this->removeSessionFromRedis($user->id, $token);
        
        JWTAuth::invalidate($token);

        return response()->json([
            'message' => 'Your account has been deactivated successfully'
        ]);
    }

    public function reactivate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if ($user->is_active) {
            return response()->json(['message' => 'Account is already active'], 400);
        }

        $user->update(['is_active' => true]);

        $token = JWTAuth::fromUser($user);
        
        $this->storeSessionInRedis($user->id, $token);

        return response()->json([
            'message' => 'Account reactivated successfully',
            'user' => new UserResource($user),
            'token' => $token,
        ]);
    }

    private function storeSessionInRedis($userId, $token)
    {
        try {
            $tokenId = JWTAuth::setToken($token)->getPayload()->get('jti');
            
            Redis::setex(
                "user_session:{$userId}:{$tokenId}", 
                config('jwt.ttl') * 60, 
                json_encode([
                    'user_id' => $userId,
                    'logged_in_at' => now()->toIso8601String(),
                    'ip_address' => request()->ip(),
                ])
            );
        } catch (\Exception $e) {
            \Log::error('Redis session storage failed: ' . $e->getMessage());
        }
    }

    private function removeSessionFromRedis($userId, $token)
    {
        try {
            $tokenId = JWTAuth::setToken($token)->getPayload()->get('jti');
            Redis::del("user_session:{$userId}:{$tokenId}");
        } catch (\Exception $e) {
            \Log::error('Redis session removal failed: ' . $e->getMessage());
        }
    }
}