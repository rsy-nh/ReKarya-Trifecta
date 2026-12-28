<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SettingController extends Controller
{
    private function currentUser(): ?User
    {
        if (Auth::check()) {
            return Auth::user();
        }

        $userId = session('user_id');
        return $userId ? User::find($userId) : null;
    }

    private function maskEmail(string $email): string
    {
        if (!str_contains($email, '@')) {
            return $email;
        }

        [$local, $domain] = explode('@', $email, 2);
        $visible = substr($local, 0, min(2, strlen($local)));
        $stars = str_repeat('*', max(5, strlen($local) - strlen($visible)));

        return $visible . $stars . '@' . $domain;
    }

    private function getDevices(User $user, Request $request): array
    {
        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            $currentSessionId = $request->session()->getId();

            $rows = DB::table('sessions')
                ->where('user_id', $user->id)
                ->orderByDesc('last_activity')
                ->get();

            if ($rows->isNotEmpty()) {
                return $rows->map(function ($row) use ($currentSessionId) {
                    $ua = strtolower($row->user_agent ?? '');
                    $isMobile = str_contains($ua, 'android') || str_contains($ua, 'iphone');

                    return [
                        'id' => $row->id,
                        'name' => $isMobile ? 'Android · Mobile Browser' : 'Windows PC · Chrome',
                        'location' => 'Jakarta, Indonesia',
                        'status' => $row->id === $currentSessionId
                            ? 'Aktif sekarang'
                            : Carbon::createFromTimestamp($row->last_activity)->locale('id')->diffForHumans(),
                        'is_current' => $row->id === $currentSessionId,
                        'type' => $isMobile ? 'mobile' : 'desktop',
                    ];
                })->toArray();
            }
        }

        // Fallback tampilan saat SESSION_DRIVER masih 'file'
        return [
            [
                'id' => 'current',
                'name' => 'Windows PC · Chrome',
                'location' => 'Jakarta, Indonesia',
                'status' => 'Aktif sekarang',
                'is_current' => true,
                'type' => 'desktop',
            ],
            [
                'id' => 'secondary',
                'name' => 'Android · Poco F6',
                'location' => 'Jakarta, Indonesia',
                'status' => '2 jam lalu',
                'is_current' => false,
                'type' => 'mobile',
            ],
        ];
    }

    public function index(Request $request)
    {
        $user = $this->currentUser();
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $setting = UserSetting::firstOrCreate(
            ['user_id' => $user->id],
            [
                'bahasa' => 'id',
                'zona_waktu' => 'Asia/Jakarta',
                'mata_uang' => 'IDR',
                'opsi_kemasan' => 'wadah_sendiri',
                'notif_status_pesanan' => true,
                'notif_promo_eco' => true,
                'notif_pesan' => true,
                'notif_newsletter' => false,
                'tampilkan_toko' => true,
                'two_factor_enabled' => false,
            ]
        );

        $maskedEmail = $this->maskEmail($user->email ?? 'user@email.com');
        $lastUpdated = ($setting->updated_at ?? now())->locale('id')->translatedFormat('d M Y');
        $devices = $this->getDevices($user, $request);

        return view('pengaturan', compact('user', 'setting', 'maskedEmail', 'lastUpdated', 'devices'));
    }

    public function update(Request $request)
    {
        $user = $this->currentUser();
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'bahasa' => 'required|in:id,en',
            'zona_waktu' => 'required|in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura',
            'mata_uang' => 'required|in:IDR,USD',
            'opsi_kemasan' => 'required|in:wadah_sendiri,kardus_daur_ulang,kertas_kraft',
        ]);

        UserSetting::updateOrCreate(
            ['user_id' => $user->id],
            [
                'bahasa' => $validated['bahasa'],
                'zona_waktu' => $validated['zona_waktu'],
                'mata_uang' => $validated['mata_uang'],
                'opsi_kemasan' => $validated['opsi_kemasan'],
                'notif_status_pesanan' => $request->boolean('notif_status_pesanan'),
                'notif_promo_eco' => $request->boolean('notif_promo_eco'),
                'notif_pesan' => $request->boolean('notif_pesan'),
                'notif_newsletter' => $request->boolean('notif_newsletter'),
                'tampilkan_toko' => $request->boolean('tampilkan_toko'),
                'two_factor_enabled' => $request->boolean('two_factor_enabled'),
            ]
        );

        return redirect()->route('pengaturan.index')
            ->with('success', 'Perubahan pengaturan akun berhasil disimpan!');
    }

    public function downloadData()
    {
        $user = $this->currentUser();
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $setting = UserSetting::where('user_id', $user->id)->first();

        $payload = [
            'akun' => [
                'nama' => $user->name,
                'email' => $user->email,
                'bergabung_pada' => optional($user->created_at)->toDateTimeString(),
            ],
            'pengaturan' => $setting ? $setting->only([
                'bahasa',
                'zona_waktu',
                'mata_uang',
                'opsi_kemasan',
                'notif_status_pesanan',
                'notif_promo_eco',
                'notif_pesan',
                'notif_newsletter',
                'tampilkan_toko',
                'two_factor_enabled',
            ]) : [],
            'diunduh_pada' => now()->toDateTimeString(),
        ];

        $filename = 'data-akun-rekarya-' . $user->id . '.json';

        return response()->streamDownload(function () use ($payload) {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    public function logoutDevice(Request $request, string $sessionId)
    {
        $user = $this->currentUser();
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            if ($sessionId !== $request->session()->getId()) {
                DB::table('sessions')
                    ->where('id', $sessionId)
                    ->where('user_id', $user->id)
                    ->delete();
            }
        }

        return redirect()->route('pengaturan.index')
            ->with('success', 'Sesi perangkat tersebut berhasil dikeluarkan.');
    }

    public function destroyAccount(Request $request)
    {
        $user = $this->currentUser();
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        UserSetting::where('user_id', $user->id)->delete();
        $user->delete();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Akun ReKarya Anda telah berhasil dihapus.');
    }
}