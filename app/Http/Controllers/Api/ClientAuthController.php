<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterClientRequest;
use App\Http\Requests\SendVerficationCodeRequest;
use App\Http\Requests\VerfyEmailRequest;
use App\Http\Services\AuthService;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;

class ClientAuthController extends Controller
{
    public function register(RegisterClientRequest $request, AuthService $authService)
    {
        // getting validated data
        $data = $request->validated();
        // creation User in DataBase 
        $authService->registerclient($data);
        // returning response For User
        return response()->json([
            'success' => true,
            'message' => 'Client registered successfully , Please verify your email or phone number',
            'data' => $data
        ], 201);
    }
    public function sendVerificationCode(SendVerficationCodeRequest $request, AuthService $authService)
    {
        // Validating request data
        $data = $request->validated();
        // Call AuthService to send verification code
        $authService->sendClientVerificationCode($data);
        // Sending success response 
        return response()->json([
            'success' => true,
            'message' => 'Verification code send successfully',
        ], 200);
    }
    public function verifyEmail(VerfyEmailRequest $request, AuthService $authService)
    {
        // validating request data
        $data = $request->validated();
        // fetching User for email 
        $resposne =  $authService->ChechEmailVerification($data);
        // sending response 
        return response()->json([$resposne['status'], $resposne['message']], $resposne['code']);
    }
    public function login(LoginRequest $request, AuthService $authService)
    {
        // validating request data
        $data = $request->validated();
        // fetching User for email 
        $response = $authService->clientLogin($data);
        // sending response 
        return response()->json([$response['status'], $response['message'], $response['data']], $response['code']);
    }
}
