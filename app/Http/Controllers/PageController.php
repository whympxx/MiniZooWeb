<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $ticketStats = [
            'total_orders' => $user->orders()->count(),
            'paid_orders' => $user->orders()->status('paid')->count(),
            'pending_orders' => $user->orders()->status('pending')->count(),
            'total_tickets' => (int) $user->orders()->sum('jumlah'),
        ];

        return view('pages.dashboard', ['user' => $user, 'ticket_stats' => $ticketStats]);
    }

    public function home(Request $request): View
    {
        return view('pages.home', ['user' => $request->user()]);
    }

    public function peta(Request $request): View
    {
        return view('pages.peta', ['user' => $request->user()]);
    }

    public function statistik(Request $request): View
    {
        $paidOrders = Order::status('paid')->get(['jumlah', 'tanggal', 'waktu_pesan']);

        $monthlyTickets = (int) $paidOrders
            ->filter(fn (Order $o) => $o->tanggal && $o->tanggal->isCurrentMonth())
            ->sum('jumlah');

        $totalTicketsSold = (int) $paidOrders->sum('jumlah');
        $upcomingTickets = (int) $paidOrders
            ->filter(fn (Order $o) => $o->tanggal && $o->tanggal->greaterThanOrEqualTo(today()))
            ->sum('jumlah');

        // Hitung distribusi tiket terjual berdasarkan hari kunjungan (Sen..Min)
        $dayNames = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];
        $countsByDay = array_fill(1, 7, 0);
        foreach ($paidOrders as $order) {
            if ($order->tanggal) {
                $countsByDay[$order->tanggal->dayOfWeekIso] += $order->jumlah;
            }
        }
        $weekly = collect($dayNames)->map(fn ($label, $iso) => [$label, $countsByDay[$iso]])->values()->all();

        return view('pages.statistik', [
            'user' => $request->user(),
            'monthly_tickets' => $monthlyTickets,
            'total_tickets_sold' => $totalTicketsSold,
            'upcoming_tickets' => $upcomingTickets,
            'weekly' => $weekly,
        ]);
    }
}
