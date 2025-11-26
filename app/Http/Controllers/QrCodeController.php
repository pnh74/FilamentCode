<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\QrCodeScan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QrCodeController extends Controller
{
    public function redirect($code, Request $request)
    {
        $qrCode = QrCode::where('code', $code)->firstOrFail();

        // 1. Log Analytics
        $this->logScan($qrCode, $request);

        // 2. Check Dynamic Rules
        $redirectUrl = $this->applyRules($qrCode, $request);

        return redirect($redirectUrl);
    }

    private function logScan($qrCode, $request)
    {
        // Basic IP Geolocation (Mock or Simple API)
        $ip = $request->ip();
        // In a real app, use a service like ipinfo.io or maxmind
        // For now, we'll just store the IP.
        
        $agent = $request->userAgent();
        
        // Simple device detection logic
        $deviceType = 'desktop';
        if (preg_match('/(iPhone|iPod|iPad|Android|BlackBerry|Mobile)/i', $agent)) {
            $deviceType = 'mobile';
        }

        $os = 'Unknown';
        if (preg_match('/iphone/i', $agent)) $os = 'iOS';
        elseif (preg_match('/android/i', $agent)) $os = 'Android';
        elseif (preg_match('/windows/i', $agent)) $os = 'Windows';

        QrCodeScan::create([
            'qr_code_id' => $qrCode->id,
            'ip_address' => $ip,
            'user_agent' => $agent,
            'device_type' => $deviceType,
            'os' => $os,
            'scanned_at' => now(),
        ]);
    }

    private function applyRules($qrCode, $request)
    {
        $rules = $qrCode->rules; // Assuming relationship is defined

        foreach ($rules as $rule) {
            if ($this->matchesRule($rule, $request)) {
                return $rule->redirect_url;
            }
        }

        return $qrCode->target_url;
    }

    private function matchesRule($rule, $request)
    {
        switch ($rule->type) {
            case 'time':
                // Format: "08:00-11:00"
                $now = now()->format('H:i');
                [$start, $end] = explode('-', $rule->value);
                return $now >= $start && $now <= $end;
            
            case 'language':
                // Check Accept-Language header
                $browserLang = substr($request->server('HTTP_ACCEPT_LANGUAGE'), 0, 2);
                return $browserLang === $rule->value;

            case 'device':
                $agent = $request->userAgent();
                if ($rule->value === 'iOS') return preg_match('/iphone|ipad/i', $agent);
                if ($rule->value === 'Android') return preg_match('/android/i', $agent);
                return false;
        }

        return false;
    }
}
