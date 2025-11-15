<?php
namespace App\Services;

use App\Models\Otp;
use Illuminate\Support\Carbon;

class OtpService
{
    public function generate($identifier)
    {
        $code = rand(100000, 999999);

        Otp::create([
            'identifier' => $identifier,
            'otp' => $code,
            'expires_at' => Carbon::now()->addMinutes(5),
        ]);

        return $code;
    }

    public function verify($identifier, $otp)
    {
        $record = Otp::where('identifier', $identifier)
            ->where('otp', $otp)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$record) {
            return false;
        }

        $record->update(['is_used' => true]);

        return true;
    }
}
