<?php

namespace App\Http\Services;

use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthService
{
    // AuthService class content
    public function registerclient(array $data)
    {
        // Registration logic here
        $user = User::create([
            'First_name' => $data['First_name'],
            'Last_name' => $data['Last_name'],
            'email' => $data['email'],
            'phone_number' => $data['phone_number'],
            'password' => bcrypt($data['password']),
            'password' => bcrypt($data['password']),
        ]);
        $user->assignRole('client');
        return $user;
    }
    public function sendClientVerificationCode(array $data)
    {
        // creation and storing otp
        $identifier = $data['id'];
        $code = rand(100000, 999999);
        Otp::create([
            'user_id' => $identifier,
            'identifier' => $identifier,
            'code' => $code,
            'type' => $data['type'],
            'purpose' => 'verify_account',
            'expires_at' => now()->addMinutes(10),
        ]);
        $user = User::find($identifier);
        //  Here you would typically send the code via email or SMS
        if ($data['type'] == 'email') {
            // Send email logic
            Mail::raw("Your verification code is: $code", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Email Verification Code');
            });
        } elseif ($data['type'] == 'phone') {
            // // Send SMS logic (using a hypothetical SMS service)
            // SmsService::send($user->phone_number, "Your verification code is: $code");
        }
    }
    public function ChechEmailVerification(array $data)
    {
        $resonse = [];
        $user = User::where('email', $data['email'])->first();
        // checking if email is already verified
        if ($user->is_email_verified) {
            $resonse = [
                'success' => false,
                'message' => 'Email is already verified',
                'code' => 400,
            ];
        }
        // fetching code from otps table
        $code = Otp::where('identifier', $user->id)
            ->where('code', $data['code'])
            ->where('type', 'email')
            ->where('purpose', 'verify_account')
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->first();
        // if code is valid , verify email
        if ($code != null) {
            $user->update(['email_verified_at' => now()]);
            $code->update(['is_used' => true]);
            $resonse = [
                'status' => true,
                'message' => ' Email Verfying successfully',
                'code' => 200,
            ];
        }
        return $resonse;
    }
    public function clientLogin(array $data)
    {
        $response = [];
        $identifier = $data['email'];
        $password = $data['password'];
        $user = User::where('email', $identifier)->first();
        // checking  password validity
        if (!$user->password || !Hash::check($password, $user->password)) {
            $response = [
                'status' => 'error',
                'message' => 'Invalid credentials',
                'data' => '',
                'code' => 401
            ];
        }
        // checking if user is verified
        else if (!$user->email_verified_at) {
            $response = [
                'status' => 'error',
                'message' => 'Account not verified ,Please Verfy your Account then Try Again',
                'data' => '',
                'code' => 403
            ];
        }
        // create token via sanctum
        else {
            $token = $user->createToken('auth_token')->plainTextToken;

            $response = [
                'status' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => $user,
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                ],
                'code' => 200,
            ];
        }
        // sending resposne 
        return $response;
    }
}
