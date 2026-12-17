<?php

namespace App\Http\Controllers;

use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class RaportController extends Controller
{
    private const LOCAL_ERAPOR_PATH = 'C:\\Users\\muham\\.gemini\\antigravity\\scratch\\erapor-sma';

    public function index(): RedirectResponse|View
    {
        $setting = SchoolSetting::current();
        $targetUrl = $setting->effective_raport_url;

        $parsed = parse_url($targetUrl);
        $host = strtolower((string) ($parsed['host'] ?? ''));
        $port = (int) ($parsed['port'] ?? 80);

        $isLocalRaportTarget = in_array($host, ['127.0.0.1', 'localhost'], true) && $port === 8001;

        if (! $isLocalRaportTarget) {
            return redirect()->away($targetUrl);
        }

        if ($this->isPortOpen('127.0.0.1', 8001)) {
            return redirect()->away($targetUrl);
        }

        if (File::exists(self::LOCAL_ERAPOR_PATH.DIRECTORY_SEPARATOR.'artisan')) {
            $this->startLocalEraporServer();

            for ($i = 0; $i < 15; $i++) {
                usleep(200000);
                if ($this->isPortOpen('127.0.0.1', 8001)) {
                    return redirect()->away($targetUrl);
                }
            }
        }

        return view('public.raport-unavailable', [
            'setting' => $setting,
            'targetUrl' => $targetUrl,
            'localPath' => self::LOCAL_ERAPOR_PATH,
        ]);
    }

    private function isPortOpen(string $host, int $port): bool
    {
        $conn = @fsockopen($host, $port, $errno, $errstr, 0.3);
        if (is_resource($conn)) {
            fclose($conn);

            return true;
        }

        return false;
    }

    private function startLocalEraporServer(): void
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return;
        }

        $bat = base_path('start-erapor-8001.bat');
        if (! File::exists($bat)) {
            return;
        }

        $cmd = 'start /B "" "'.$bat.'" "'.PHP_BINARY.'" > NUL 2>&1';

        $handle = @popen($cmd, 'r');
        if (is_resource($handle)) {
            pclose($handle);
        }
    }
}
