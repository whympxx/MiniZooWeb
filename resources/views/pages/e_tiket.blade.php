@extends('layouts.zoo')

@section('title', 'E-Tiket #'.$order->id)
@section('no-nav', true)

@push('head')
<style>
    @media print {
        .no-print, .zoo-scenery { display: none !important; }
        body.zoo-body { background: #fff !important; }
        .ticket-3d { box-shadow: none !important; transform: none !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
@endpush

@section('content')
@php
    $emoji = ['dewasa' => '🧑', 'anak' => '🧒', 'keluarga' => '👨‍👩‍👧‍👦'][$order->kategori] ?? '🎟️';
    $ticketCode = $order->ticketCode();
    $hash = hash('sha256', $ticketCode.'|'.$order->email.'|'.$order->jumlah);
    $bars = [];
    $x = 6;
    for ($i = 0; $i < 46; $i++) {
        $nibble = hexdec($hash[$i % strlen($hash)]);
        $w = ($nibble % 3) + 1;
        $gap = (($nibble >> 2) % 3) + 1;
        if ($x + $w < 294) {
            $bars[] = [$x, $w];
        }
        $x += $w + $gap + 1;
    }
@endphp
<div class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-lg">
        <div class="ticket-3d pop-in" data-tilt="10">
            <div class="stripe"></div>
            <div class="p-7 text-center">
                <div class="pop text-5xl">🦁</div>
                <h1 class="font-display text-2xl font-bold mt-2">E-Tiket Kebun Binatang Safari</h1>
                <p class="text-green-200 text-sm font-semibold">Tunjukkan tiket ini saat check-in</p>
            </div>
            <div class="perforation mx-6"></div>
            <div class="p-7 space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-green-200">Kode Tiket</span><span class="font-mono font-bold text-yellow-300 text-base">{{ $ticketCode }}</span></div>
                <div class="flex justify-between"><span class="text-green-200">Nama</span><span class="font-bold">{{ $order->nama }}</span></div>
                <div class="flex justify-between"><span class="text-green-200">Tanggal Kunjungan</span><span class="font-bold">{{ $order->tanggal->translatedFormat('d F Y') }}</span></div>
                <div class="flex justify-between"><span class="text-green-200">Kategori</span><span class="font-bold">{{ $emoji }} {{ $order->kategoriLabel() }}</span></div>
                <div class="flex justify-between"><span class="text-green-200">Jumlah</span><span class="font-bold">{{ $order->jumlah }} tiket</span></div>
                <div class="flex justify-between"><span class="text-green-200">Metode Pembayaran</span><span class="font-bold">{{ $order->metode_pembayaran ?? '-' }}</span></div>
                <div class="flex justify-between"><span class="text-green-200">Status Masuk</span><span class="font-bold">{{ $order->checked_in_at ? '✅ Sudah check-in '.$order->checked_in_at->format('d M Y H:i') : '🎫 Belum digunakan' }}</span></div>
                <div class="flex justify-between items-center pt-2">
                    <span class="text-green-200">Total Dibayar</span>
                    <span class="font-display text-2xl font-bold text-yellow-300">Rp {{ number_format($order->totalPrice(), 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="perforation mx-6"></div>
            <div class="p-7">
                <div class="bg-white rounded-xl p-3 text-center">
                    <svg viewBox="0 0 300 56" class="w-full h-14" role="img" aria-label="Barcode {{ $ticketCode }}">
                        @foreach ($bars as [$bx, $bw])
                            <rect x="{{ $bx }}" y="2" width="{{ $bw }}" height="52" fill="#052e16" rx="0.5"/>
                        @endforeach
                    </svg>
                    <div class="font-mono text-xs font-bold text-green-900 tracking-widest mt-1">{{ $ticketCode }}</div>
                </div>
                <p class="text-xs text-green-200 text-center mt-3">Dibayar pada {{ $order->waktu_bayar?->format('d/m/Y H:i') ?? '-' }}</p>
            </div>
        </div>

        <div class="no-print flex gap-3 mt-8">
            <button onclick="window.print()" class="btn-zoo sky flex-1">🖨️ Cetak / Simpan PDF</button>
            <a href="{{ route('tiket.riwayat') }}" class="btn-zoo flex-1">📋 Riwayat Pesanan</a>
        </div>
    </div>
</div>
@endsection
