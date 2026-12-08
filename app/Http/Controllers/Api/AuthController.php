<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RequestLoginOtpRequest;
use App\Http\Requests\RequestPasswordOtpRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyLoginOtpRequest;
use App\Http\Requests\VerifyPasswordOtpRequest;
use App\Http\Resources\UserResource;
use App\Models\LoginOtp;
use App\Models\PasswordOtp;
use App\Models\User;
use App\Notifications\ResearchOtpNotification;
use App\Support\ApiResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function requestLoginOtp(RequestLoginOtpRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user) return ApiResponse::success(null, 'If the account exists, a code has been sent.');

        $existing = LoginOtp::where('user_id', $user->id)->first();
        if ($existing && $existing->sent_at->gt(now()->subSeconds(60))) {
            return ApiResponse::success(null, 'If the account exists, a code has been sent.');
        }

        $code = (string) random_int(100000, 999999);
        LoginOtp::updateOrCreate(['user_id' => $user->id], [
            'otp_hash' => Hash::make($code), 'attempts' => 0,
            'sent_at' => now(), 'expires_at' => now()->addMinutes(5), 'used_at' => null,
        ]);
        $user->notify(new ResearchOtpNotification($code, 'login'));

        return ApiResponse::success(null, 'If the account exists, a code has been sent.');
    }

    public function verifyLoginOtp(VerifyLoginOtpRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        $otp = $user ? LoginOtp::where('user_id', $user->id)->first() : null;

        if (!$otp || $otp->used_at || $otp->expires_at->isPast() || $otp->attempts >= 3 || !Hash::check($request->code, $otp->otp_hash)) {
            if ($otp && !$otp->used_at && !$otp->expires_at->isPast() && $otp->attempts < 3) {
                $otp->increment('attempts');
            }
            return ApiResponse::error('The supplied verification details are invalid.', 422);
        }

        $otp->update(['used_at' => now()]);
        $token = $user->createToken('research-workflow')->plainTextToken;

        return ApiResponse::success(['token' => $token, 'user' => new UserResource($user)], 'Login successful.');
    }

    public function requestPasswordOtp(RequestPasswordOtpRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $code = (string) random_int(100000, 999999);
            PasswordOtp::where('email', $user->email)->delete();
            PasswordOtp::create([
                'email' => $user->email, 'otp_hash' => Hash::make($code),
                'attempts' => 0, 'expires_at' => now()->addMinutes(5),
            ]);
            $user->notify(new ResearchOtpNotification($code, 'password recovery'));
        }

        return ApiResponse::success(null, 'If the account exists, a code has been sent.');
    }

    public function verifyPasswordOtp(VerifyPasswordOtpRequest $request)
    {
        $otp = PasswordOtp::where('email', $request->email)->latest()->first();
        if (!$otp || $otp->verified_at || $otp->expires_at->isPast() || $otp->attempts >= 3 || !Hash::check($request->code, $otp->otp_hash)) {
            if ($otp && !$otp->verified_at && !$otp->expires_at->isPast() && $otp->attempts < 3) $otp->increment('attempts');
            return ApiResponse::error('The supplied verification details are invalid.', 422);
        }

        $resetToken = Str::random(64);
        $otp->update(['verified_at' => now(), 'reset_token_hash' => Hash::make($resetToken)]);

        return ApiResponse::success(['reset_token' => $resetToken], 'Code verified.');
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $otp = PasswordOtp::where('email', $request->email)->whereNotNull('verified_at')->latest()->first();
        if (!$otp || $otp->verified_at->lt(now()->subMinutes(10)) || !$otp->reset_token_hash || !Hash::check($request->reset_token, $otp->reset_token_hash)) {
            return ApiResponse::error('Invalid or expired reset token.', 422);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) return ApiResponse::error('Invalid or expired reset token.', 422);

        $user->update(['password' => Hash::make($request->password)]);
        $user->tokens()->delete();
        PasswordOtp::where('email', $request->email)->delete();

        return ApiResponse::success(null, 'Password updated. Please log in again.');
    }

    public function logout()
    {
        request()->user()->currentAccessToken()->delete();
        return ApiResponse::success(null, 'Logged out.');
    }
}
