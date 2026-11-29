<?php

use App\Models\Order;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pengganti create_admin_account.php / fix_admin.php / setup_admin.php
Artisan::command('zoo:create-admin {email} {username} {--password=}', function (string $email, string $username) {
    $password = $this->option('password') ?: $this->secret('Password admin');

    $validator = Validator::make(compact('email', 'username', 'password'), [
        'email' => ['required', 'email', 'max:100'],
        'username' => ['required', 'min:3', 'max:50'],
        'password' => ['required', 'min:8'],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    $user = User::updateOrCreate(
        ['email' => $email],
        ['username' => $username, 'password' => $password, 'role' => 'admin', 'is_active' => true]
    );

    $this->info("Admin {$user->email} siap digunakan.");
})->purpose('Buat atau perbarui akun admin');

// Laporan harian pesanan ke email admin (toggle "Laporan Harian Email" di Pengaturan Admin)
Artisan::command('zoo:daily-report {--force : Kirim walau toggle laporan harian nonaktif}', function () {
    $settings = Settings::get('notification_settings');

    if (! $this->option('force') && (empty($settings['email_notifications']) || empty($settings['daily_report_email']))) {
        $this->info('Laporan harian dinonaktifkan di pengaturan.');

        return 0;
    }

    $day = now()->subDay();
    $orders = Order::whereDate('waktu_pesan', $day->toDateString())->get();
    $paid = $orders->where('status', 'paid');

    $body = implode("\n", [
        'Laporan Harian Kebun Binatang Safari - '.$day->translatedFormat('d F Y'),
        '',
        'Pesanan baru     : '.$orders->count(),
        'Dikonfirmasi     : '.$paid->count(),
        'Menunggu         : '.$orders->where('status', 'pending')->count(),
        'Ditolak          : '.$orders->where('status', 'failed')->count(),
        'Tiket terjual    : '.$paid->sum('jumlah'),
        'Pendapatan       : Rp '.number_format($paid->sum(fn ($o) => $o->totalPrice()), 0, ',', '.'),
    ]);

    $recipients = User::where('role', 'admin')->where('is_active', true)->pluck('email')->filter()->all();
    if ($recipients === []) {
        $this->warn('Tidak ada admin aktif untuk menerima laporan.');

        return 0;
    }

    Mail::raw($body, function ($message) use ($recipients, $day) {
        $message->to($recipients)->subject('Laporan Harian Safari - '.$day->format('d/m/Y'));
    });

    $this->info('Laporan harian dikirim ke '.count($recipients).' admin.');
})->purpose('Kirim laporan harian pesanan ke email admin');

Schedule::command('zoo:daily-report')->dailyAt('07:00');
