<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Services\WhatsappService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\OtpVerification;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class OtpController extends Controller
{
    public function index()
    {
        return view('verify');
    }
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $userId = session('verify_user_id');

        $otp = OtpVerification::where('user_id', $userId)
            ->whereNull('verified_at')
            ->where('expired_at', '>', now())
            ->latest()
            ->first();

        if (!$otp || !Hash::check($request->otp, $otp->otp_code)) {
            return back()->withErrors(['otp' => 'OTP tidak valid']);
        }

        $otp->update(['verified_at' => now()]);

        $user = User::findOrFail($userId);

        if ($otp->channel === 'email') {
            $user->update(['email_verified_at' => now()]);
        } else {
            $user->update(['phone_verified_at' => now()]);
        }

        auth()->login($user);

        return redirect('/');
    }
    public function resend()
    {
        $userId = session('verify_user_id');
        $user = User::findOrFail($userId);

        $otp = rand(100000, 999999);

        OtpVerification::create([
            'user_id' => $user->id,
            'otp_code' => Hash::make($otp),
            'channel' => $user->email ? 'email' : 'whatsapp',
            'expired_at' => now()->addMinutes(5),
        ]);

        if ($user->email) {
            Mail::raw("Kode OTP Anda: $otp", fn($m) =>
                $m->to($user->email)->subject('OTP Baru'));
        } else {
            WhatsappService::sendOtp($user->phone, $otp);
        }

        return response()->json(['success' => true]);
    }

}
