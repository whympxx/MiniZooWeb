<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.csrf')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/admin-tailwind.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-settings.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @include('admin.partials.theme')
</head>
<body class="zoo-body zoo-admin min-h-screen">
    @include('partials.scenery')
    <!-- Navigation -->
    @include('admin.partials.nav')

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2 admin-title">
                <i class="fas fa-cog text-indigo-500 mr-3"></i>Pengaturan Sistem
            </h1>
            <p class="text-gray-600 text-lg">Kelola pengaturan sistem dan konfigurasi aplikasi</p>
        </div>

        <!-- Success Message -->
        @if (session('success_message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 animate-fade-in">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success_message') }}
            </div>
        </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
            <div class="flex items-start">
                <i class="fas fa-exclamation-circle mr-2 mt-1"></i>
                <div>
                    <p class="font-semibold">Perubahan tidak disimpan:</p>
                    <ul class="list-disc list-inside text-sm mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <!-- Settings Navigation -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex flex-wrap gap-4">
                <button type="button" onclick="showSection('ticket-prices', this)" data-section="ticket-prices" class="settings-nav-btn active bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium transition-all duration-300 hover:bg-indigo-700 transform hover:scale-105">
                    <i class="fas fa-ticket-alt mr-2"></i>Harga Tiket
                </button>
                <button type="button" onclick="showSection('system-settings', this)" data-section="system-settings" class="settings-nav-btn bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-medium transition-all duration-300 hover:bg-gray-300 transform hover:scale-105">
                    <i class="fas fa-cogs mr-2"></i>Pengaturan Sistem
                </button>
                <button type="button" onclick="showSection('notification-settings', this)" data-section="notification-settings" class="settings-nav-btn bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-medium transition-all duration-300 hover:bg-gray-300 transform hover:scale-105">
                    <i class="fas fa-bell mr-2"></i>Notifikasi
                </button>
                <button type="button" onclick="showSection('backup-restore', this)" data-section="backup-restore" class="settings-nav-btn bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-medium transition-all duration-300 hover:bg-gray-300 transform hover:scale-105">
                    <i class="fas fa-database mr-2"></i>Backup & Restore
                </button>
            </div>
        </div>

        <!-- Ticket Prices Section -->
        <div id="ticket-prices" class="settings-section">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-ticket-alt text-green-500 mr-3"></i>
                        Pengaturan Harga Tiket
                    </h2>
                    <p class="text-gray-600 mt-1">Atur harga tiket untuk berbagai kategori pengunjung</p>
                </div>
                
                <form method="POST" action="{{ route('admin.settings.update') }}" class="p-6">
                @csrf
                    <input type="hidden" name="action" value="update_ticket_prices">
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="setting-card">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user mr-2 text-blue-500"></i>Harga Tiket Dewasa
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                                <input type="number" name="price_dewasa" value="{{ $ticket_prices['dewasa'] }}" 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300">
                            </div>
                        </div>
                        
                        <div class="setting-card">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-child mr-2 text-green-500"></i>Harga Tiket Anak
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                                <input type="number" name="price_anak" value="{{ $ticket_prices['anak'] }}" 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300">
                            </div>
                        </div>
                        
                        <div class="setting-card">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-users mr-2 text-purple-500"></i>Harga Tiket Keluarga
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                                <input type="number" name="price_keluarga" value="{{ $ticket_prices['keluarga'] }}" 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-medium transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- System Settings Section -->
        <div id="system-settings" class="settings-section hidden">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-cogs text-blue-500 mr-3"></i>
                        Pengaturan Sistem
                    </h2>
                    <p class="text-gray-600 mt-1">Konfigurasi pengaturan umum sistem</p>
                </div>
                
                <form method="POST" action="{{ route('admin.settings.update') }}" class="p-6">
                @csrf
                    <input type="hidden" name="action" value="update_system_settings">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="setting-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-tools mr-2 text-orange-500"></i>Mode Maintenance
                                    </label>
                                    <p class="text-sm text-gray-500">Aktifkan mode maintenance untuk sementara menonaktifkan sistem</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="maintenance_mode" {{ $system_settings['maintenance_mode'] ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="setting-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-robot mr-2 text-green-500"></i>Auto Konfirmasi Order
                                    </label>
                                    <p class="text-sm text-gray-500">Jika aktif, pesanan langsung dikonfirmasi setelah user membayar. Jika nonaktif, pembayaran menunggu verifikasi admin.</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="auto_confirm_orders" {{ $system_settings['auto_confirm_orders'] ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="setting-card">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-ticket-alt mr-2 text-purple-500"></i>Maksimal Tiket per Order
                            </label>
                            <input type="number" name="max_tickets_per_order" value="{{ $system_settings['max_tickets_per_order'] }}" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300">
                        </div>
                        
                        <div class="setting-card">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-clock mr-2 text-blue-500"></i>Jam Buka Zoo
                            </label>
                            <input type="time" name="zoo_opening_hours" value="{{ $system_settings['zoo_opening_hours'] }}" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300">
                        </div>
                        
                        <div class="setting-card">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-clock mr-2 text-red-500"></i>Jam Tutup Zoo
                            </label>
                            <input type="time" name="zoo_closing_hours" value="{{ $system_settings['zoo_closing_hours'] }}" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300">
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Notification Settings Section -->
        <div id="notification-settings" class="settings-section hidden">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-bell text-yellow-500 mr-3"></i>
                        Pengaturan Notifikasi
                    </h2>
                    <p class="text-gray-600 mt-1">Atur preferensi notifikasi sistem</p>
                </div>
                
                <form method="POST" action="{{ route('admin.settings.update') }}" class="p-6">
                @csrf
                    <input type="hidden" name="action" value="update_notification_settings">
                    
                    <div class="space-y-6">
                        <div class="setting-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-envelope mr-2 text-blue-500"></i>Notifikasi Email
                                    </label>
                                    <p class="text-sm text-gray-500">Aktifkan notifikasi melalui email</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="email_notifications" {{ $notification_settings['email_notifications'] ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="setting-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-sms mr-2 text-green-500"></i>Notifikasi SMS
                                    </label>
                                    <p class="text-sm text-gray-500">Belum tersedia &mdash; sistem belum terhubung ke penyedia SMS gateway</p>
                                </div>
                                <label class="switch opacity-50 cursor-not-allowed" title="Belum tersedia">
                                    <input type="checkbox" name="sms_notifications" disabled>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="setting-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-check-circle mr-2 text-green-500"></i>Email Konfirmasi Order
                                    </label>
                                    <p class="text-sm text-gray-500">Kirim email saat order dikonfirmasi</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="order_confirmation_email" {{ $notification_settings['order_confirmation_email'] ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="setting-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-times-circle mr-2 text-red-500"></i>Email Penolakan Order
                                    </label>
                                    <p class="text-sm text-gray-500">Kirim email saat order ditolak</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="order_rejection_email" {{ $notification_settings['order_rejection_email'] ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="setting-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-chart-bar mr-2 text-purple-500"></i>Laporan Harian Email
                                    </label>
                                    <p class="text-sm text-gray-500">Kirim ringkasan pesanan kemarin ke email semua admin setiap hari pukul 07:00 (memerlukan Laravel scheduler aktif)</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="daily_report_email" {{ $notification_settings['daily_report_email'] ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-medium transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Backup & Restore Section -->
        <div id="backup-restore" class="settings-section hidden">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-database text-purple-500 mr-3"></i>
                        Backup & Restore
                    </h2>
                    <p class="text-gray-600 mt-1">Kelola backup dan restore database</p>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="setting-card">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                <i class="fas fa-download mr-2 text-green-500"></i>Buat Backup
                            </h3>
                            <p class="text-sm text-gray-600 mb-4">Buat backup database untuk keamanan data</p>
                            <button type="button" onclick="createBackup(this)" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-download mr-2"></i>Buat Backup
                            </button>
                        </div>
                        
                        <div class="setting-card">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                <i class="fas fa-upload mr-2 text-blue-500"></i>Restore Database
                            </h3>
                            <p class="text-sm text-gray-600 mb-4">Restore database dari file backup</p>
                            <p class="text-xs text-red-600 mb-4"><i class="fas fa-exclamation-triangle mr-1"></i>Seluruh data saat ini akan ditimpa oleh isi file backup.</p>
                            <input type="file" id="backupFile" accept=".sql" class="hidden">
                            <button type="button" id="restoreButton" onclick="document.getElementById('backupFile').click()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-upload mr-2"></i>Pilih File
                            </button>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-history mr-2 text-gray-500"></i>Riwayat Backup
                        </h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            @forelse ($backups as $item)
                                <div class="flex flex-wrap items-center justify-between gap-2 py-2 {{ $loop->last ? '' : 'border-b border-gray-200' }}">
                                    <div>
                                        <p class="text-sm font-mono font-semibold text-gray-800">{{ $item['filename'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $item['modified_at'] }} &middot; {{ $item['size'] }}</p>
                                    </div>
                                    <a href="{{ $item['download_url'] }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                        <i class="fas fa-download mr-1"></i>Unduh
                                    </a>
                                </div>
                            @empty
                                <p class="text-sm text-gray-600">Belum ada file backup. Klik <strong>Buat Backup</strong> untuk membuat yang pertama.</p>
                            @endforelse
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-robot mr-2 text-green-500"></i>Auto Konfirmasi Cepat
                        </h3>
                        <div class="bg-green-50 rounded-lg p-4">
                            <p class="text-sm text-gray-600 mb-4">Konfirmasi semua pesanan yang <strong>sudah dibayar</strong> dan masih menunggu verifikasi admin. Pesanan yang belum dibayar tidak ikut dikonfirmasi.</p>
                            <button type="button" onclick="triggerAutoConfirmation(this)" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-play mr-2"></i>Jalankan Auto Konfirmasi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showSection(sectionId, button) {
            document.querySelectorAll('.settings-section').forEach(section => {
                section.classList.add('hidden');
            });
            document.getElementById(sectionId).classList.remove('hidden');

            document.querySelectorAll('.settings-nav-btn').forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });

            // Pakai elemen tombol (bukan event.target) agar klik pada ikon <i> tetap menandai <button>
            const active = button || document.querySelector(`.settings-nav-btn[data-section="${sectionId}"]`);
            if (active) {
                active.classList.remove('bg-gray-200', 'text-gray-700');
                active.classList.add('bg-indigo-600', 'text-white');
            }
        }

        // Buka kembali tab yang baru disubmit (mis. saat ada error validasi di Pengaturan Sistem)
        @php
            $activeSection = match (old('action', session('active_section'))) {
                'update_system_settings' => 'system-settings',
                'update_notification_settings' => 'notification-settings',
                default => null,
            };
        @endphp
        @if ($activeSection)
            showSection('{{ $activeSection }}');
        @endif

        function createBackup(button) {
            if (button.disabled) return;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Membuat...';
            button.disabled = true;

            const formData = new FormData();
            formData.append('action', 'create_backup');

            fetch('{{ route('admin.settings.backup') }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Backup berhasil dibuat!\n\nFile: ${data.filename}\nSize: ${data.size}`);
                    window.open(data.download_url, '_blank');
                    window.location.reload();
                } else {
                    alert('Gagal membuat backup: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error: ' + error.message);
            })
            .finally(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }

        document.getElementById('backupFile').addEventListener('change', function () {
            const input = this;
            const file = input.files[0];
            if (!file) return;

            if (!file.name.toLowerCase().endsWith('.sql')) {
                alert('File harus berformat .sql');
                input.value = '';
                return;
            }

            if (!confirm(`Restore database dari "${file.name}"?\n\nSemua data saat ini (user, pesanan, pengaturan) akan ditimpa. Tindakan ini tidak dapat dibatalkan.`)) {
                input.value = '';
                return;
            }

            const button = document.getElementById('restoreButton');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Me-restore...';
            button.disabled = true;

            const formData = new FormData();
            formData.append('backup_file', file);

            fetch('{{ route('admin.settings.restore') }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message || (data.success ? 'Database berhasil di-restore!' : 'Restore gagal.'));
                if (data.success) window.location.reload();
            })
            .catch(error => {
                alert('Error: ' + error.message);
            })
            .finally(() => {
                button.innerHTML = originalText;
                button.disabled = false;
                input.value = '';
            });
        });

        function triggerAutoConfirmation(button) {
            if (button.disabled) return;
            if (!confirm('Konfirmasi semua pesanan yang sudah dibayar dan menunggu verifikasi admin?')) {
                return;
            }

            // Show loading state
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
            button.disabled = true;
            
            // Send auto-confirmation request
            const formData = new FormData();
            formData.append('action', 'auto_confirm_all');
            
            fetch('{{ route('admin.orders.auto-confirm') }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Auto konfirmasi berhasil!\n\nDikonfirmasi: ${data.confirmed}\nGagal: ${data.failed}\nTotal: ${data.total}`);
                } else {
                    alert('Gagal melakukan auto konfirmasi: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error: ' + error.message);
            })
            .finally(() => {
                // Restore button state
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
        
        // Auto-hide success message after 5 seconds
        setTimeout(() => {
            const successMessage = document.querySelector('.animate-fade-in');
            if (successMessage) {
                successMessage.style.opacity = '0';
                setTimeout(() => {
                    successMessage.remove();
                }, 300);
            }
        }, 5000);
    </script>
</body>
</html> 