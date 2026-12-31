<?php

namespace App\Http\Controllers;

use App\Models\LanggananPush;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/** Hidup dan matikan notification untuk telefon ini. Dipanggil oleh composables/useNotifikasi.js */
class LanggananPushController extends Controller
{
    public function store(Request $request): Response
    {
        $data = $request->validate([
            'endpoint' => ['required', 'url:https', 'max:1000', $this->pelayanSah(...)],
            'keys.p256dh' => ['required', 'string', 'max:200'],
            'keys.auth' => ['required', 'string', 'max:100'],
        ]);

        // Telefon dikongsi: notification ikut akaun terakhir yang login
        LanggananPush::updateOrCreate(['cop' => LanggananPush::cop($data['endpoint'])], [
            'user_id' => $request->user()->id,
            'endpoint' => $data['endpoint'],
            'p256dh' => $data['keys']['p256dh'],
            'auth' => $data['keys']['auth'],
        ]);

        return response()->noContent();
    }

    public function destroy(Request $request): Response
    {
        $data = $request->validate(['endpoint' => ['required', 'string', 'max:1000']]);

        LanggananPush::where('user_id', $request->user()->id)->where('cop', LanggananPush::cop($data['endpoint']))->delete();

        return response()->noContent();
    }

    private function pelayanSah(string $medan, mixed $nilai, Closure $gagal): void
    {
        $hos = (string) parse_url((string) $nilai, PHP_URL_HOST);

        if (! collect(config('push.pelayan'))->contains(fn (string $p) => $hos === $p || Str::endsWith($hos, ".{$p}"))) {
            $gagal('Browser ini tidak disokong.');
        }
    }
}
