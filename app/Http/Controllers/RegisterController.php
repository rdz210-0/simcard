<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\OtpVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Services\WhatsappService;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string',
            'identifier' => 'required',
            'password' => 'required|min:6',
        ]);

        // Tentukan email atau phone
        $isEmail = filter_var($request->identifier, FILTER_VALIDATE_EMAIL);

        $user = User::create([
            'name' => $request->name,
            'email' => $isEmail ? $request->identifier : null,
            'phone' => !$isEmail ? $request->identifier : null,
            'password' => Hash::make($request->password),
        ]);

        // Assign role Spatie
        // $user->assignRole('buyer');

        // Generate OTP
        $otp = rand(100000, 999999);

        OtpVerification::create([
            'user_id' => $user->id,
            'otp_code' => Hash::make($otp),
            'channel' => $isEmail ? 'email' : 'whatsapp',
            'expired_at' => now()->addMinutes(5),
        ]);

        // Kirim OTP
        if ($isEmail) {
            Mail::raw("Kode OTP Anda: $otp", function ($mail) use ($user) {
                $mail->to($user->email)
                    ->subject('Kode Verifikasi Akun');
            });
        } else {
            WhatsappService::sendOtp($user->phone, $otp);
        }

        session(['verify_user_id' => $user->id]);

        return redirect()->route('verify')->with('success', 'Kode OTP telah dikirim');
    }
}
