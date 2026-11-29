<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.csrf')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Admin - Safari Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/admin-tailwind.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @include('admin.partials.theme')
</head>
<body class="zoo-body zoo-admin min-h-screen">
    @include('partials.scenery')
    @include('admin.partials.nav')

    <div class="max-w-lg mx-auto px-4 py-10">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="flex flex-col items-center px-6 pt-8 pb-5 bg-gradient-to-r from-green-800 to-green-600">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fas fa-user-shield text-2xl text-yellow-300"></i>
                    <span class="text-2xl font-bold text-white tracking-wide">Buat Akun Admin</span>
                </div>
                <p class="text-green-100 text-sm">Tambahkan administrator baru untuk mengelola Safari Zoo</p>
            </div>

            <form method="POST" action="{{ route('admin.admins.store') }}" class="px-8 py-6 space-y-5">
                @csrf
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ $errors->first() }}</div>
                @endif

                <div>
                    <label class="block text-green-900 text-sm font-medium mb-1" for="username">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="Minimal 3 karakter"
                           class="w-full px-4 py-2 rounded-lg bg-green-50 text-green-900 border border-green-200 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white transition-all duration-300" minlength="3" maxlength="50" required />
                </div>

                <div>
                    <label class="block text-green-900 text-sm font-medium mb-1" for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="admin@zoo.com"
                           class="w-full px-4 py-2 rounded-lg bg-green-50 text-green-900 border border-green-200 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white transition-all duration-300" required />
                </div>

                <div>
                    <label class="block text-green-900 text-sm font-medium mb-1" for="phone">Nomor Telepon</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="cth. 081234567890" pattern="\d{10,20}"
                           class="w-full px-4 py-2 rounded-lg bg-green-50 text-green-900 border border-green-200 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white transition-all duration-300" required />
                </div>

                <div>
                    <label class="block text-green-900 text-sm font-medium mb-1" for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Masukkan password" minlength="6"
                           class="w-full px-4 py-2 rounded-lg bg-green-50 text-green-900 border border-green-200 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white transition-all duration-300" required />
                    <p class="text-green-700 text-xs mt-1">Minimal 6 karakter, harus mengandung huruf besar, huruf kecil, dan angka.</p>
                </div>

                <div>
                    <label class="block text-green-900 text-sm font-medium mb-1" for="confirm_password">Konfirmasi Password</label>
                    <input id="confirm_password" name="password_confirmation" type="password" placeholder="Ulangi password"
                           class="w-full px-4 py-2 rounded-lg bg-green-50 text-green-900 border border-green-200 focus:outline-none focus:ring-2 focus:ring-green-400 focus:bg-white transition-all duration-300" required />
                </div>

                <button type="submit" class="w-full py-2.5 rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold text-lg shadow-md transition-colors duration-200">
                    Buat Akun Admin
                </button>
            </form>

            <div class="px-8 pb-6 text-center">
                <a href="{{ route('admin.dashboard') }}" class="text-green-700 text-sm font-semibold hover:underline">← Kembali ke Admin Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
