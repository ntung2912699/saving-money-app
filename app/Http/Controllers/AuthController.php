<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    // -------------------------
    // 1. Gửi OTP
    // -------------------------
    public function sendOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required' // email hoặc phone
        ]);

        $otp = $this->otpService->generate($request->identifier);

        // nếu là email thì gửi mail
        if (filter_var($request->identifier, FILTER_VALIDATE_EMAIL)) {
            Mail::raw("Mã OTP xác thực của bạn là: $otp", function ($message) use ($request) {
                $message->to($request->identifier)->subject('Mã OTP của bạn');
            });
        }

        // phone thì dùng SMS provider (VD: Twilio – bạn cài sau)
        // else {
        //     SmsProvider::send($request->identifier, "OTP: $otp");
        // }

        return response()->json([
            'message' => 'OTP sent'
        ]);
    }

    // -------------------------
    // 2. Register
    // -------------------------
    public function register(Request $request)
    {
        $request->validate([
            'identifier' => 'required',
            'name' => 'required',
            'password' => 'required|min:6',
            'phone' => 'required|min:10',
            'otp' => 'required',
        ]);

        // verify OTP
        if (!$this->otpService->verify($request->identifier, $request->otp)) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        // xác định email / phone
        if (filter_var($request->identifier, FILTER_VALIDATE_EMAIL)) {
            if(User::where('email', $request->email)->exists()) {
                return response()->json(['message'=>'Email đã tồn tại'],400);
            }
            $email = $request->identifier;
            $phone = $request->phone;
        } else {
            if(User::where('phone', $request->identifier)->exists()) {
                return response()->json(['message'=>'Số điện thoại đã tồn tại'],400);
            }
            $email = $request->identifier;
            $phone = $request->phone;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $email,
            'phone' => $phone,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Register success',
            'data' => $user
        ], 201);
    }

    // -------------------------
    // 3. Login
    // -------------------------
    public function loginSendOtp(Request $request)
    {
        $request->validate(['identifier' => 'required']);

        $otp = $this->otpService->generate($request->identifier);

        if (filter_var($request->identifier, FILTER_VALIDATE_EMAIL)) {
            Mail::raw("OTP login của bạn là: $otp", function ($message) use ($request) {
                $message->to($request->identifier)->subject('OTP Login');
            });
        }

        return response()->json(['message' => 'OTP sent']);
    }

    public function loginVerifyOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required',
            'otp' => 'required'
        ]);

        if (!$this->otpService->verify($request->identifier, $request->otp)) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        $user = User::where('email', $request->identifier)
            ->orWhere('phone', $request->identifier)
            ->first();

        if (!$user) return response()->json(['message' => 'User not found'], 404);

        // Dùng guard api hoặc JWTAuth facade
        $token = auth('api')->login($user);
        // hoặc: $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'Login success',
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        try {
            auth('api')->logout();

            return response()->json([
                'message' => 'Logout success'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to logout',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function forgotPasswordSendOtp(Request $request)
    {
        $request->validate(['identifier' => 'required']);

        $otp = $this->otpService->generate($request->identifier);

        if (filter_var($request->identifier, FILTER_VALIDATE_EMAIL)) {
            Mail::raw("OTP reset password của bạn là: $otp", function ($message) use ($request) {
                $message->to($request->identifier)->subject('OTP Reset Password');
            });
        }

        return response()->json(['message' => 'OTP sent']);
    }

    public function forgotPasswordVerifyOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required',
            'otp' => 'required',
            'password' => 'required|min:6|confirmed' // cần thêm field password_confirmation
        ]);

        if (!$this->otpService->verify($request->identifier, $request->otp)) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        $user = User::where('email', $request->identifier)
            ->orWhere('phone', $request->identifier)
            ->first();

        if (!$user) return response()->json(['message' => 'User not found'], 404);

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['message' => 'Password reset success']);
    }

}

