<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Redis; 
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class GoogleController extends Controller
{
    /**
     * Redirect user to Google OAuth
     */
    public function redirectToGoogle()
    {
        $url = Socialite::driver('google')
            ->stateless()
            ->redirect()
            ->getTargetUrl();

        return response()->json([
            'url' => $url
        ]);
    }


    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->user();

            if (!$googleUser->getEmail()) {
                throw new \Exception('Google account does not have an email address');
            }

            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]);

            } else {
                $name = $googleUser->getName() ?: 'Google User';
                $baseUsername = Str::slug($name);
                $username = $baseUsername ?: 'user';

                $i = 1;
                while (User::where('user_name', $username)->exists()) {
                    $username = $baseUsername . $i;
                    $i++;
                }

                $user = User::create([
                    'last_name' => $name,
                    'first_name' => null,
                    'user_name' => $username,
                    'avatar' => $googleUser->getAvatar(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => null,
                    'role' => 'user',
                    'is_active' => true,
                ]);
            }

            $token = JWTAuth::fromUser($user);
            
            $this->storeSessionInRedis($user->id, $token);
            
            $frontendUrl = config("app.frontend_url", "http://localhost:8000");
            return redirect()->away(
                "{$frontendUrl}/auth/callback?token={$token}",
            );

        } catch (\Exception $e) {
            $frontendUrl = config("app.frontend_url", "http://localhost:8000");
            return redirect()->away(
                "{$frontendUrl}/login?error=google_auth_failed&debug=" . urlencode($e->getMessage()),
            );
        }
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
                    'login_method' => 'google_oauth', 
                ])
            );
        } catch (\Exception $e) {
            \Log::error('Redis session storage failed (Google OAuth): ' . $e->getMessage());
        }
    }
}