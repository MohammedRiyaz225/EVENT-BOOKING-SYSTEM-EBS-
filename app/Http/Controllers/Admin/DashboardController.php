<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_events'   => Event::count(),
            'total_bookings' => Booking::count(),
            'total_users'    => User::where('role', 'user')->count(),
            'total_revenue'  => Booking::where('status', 'confirmed')->sum('total_price'),
            'upcoming_events'=> Event::where('date', '>=', now())->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
        ];

        $recentBookings = Booking::with(['user', 'event'])->latest()->take(6)->get();
        $upcomingEvents = Event::where('date', '>=', now())->orderBy('date')->take(5)->get();

        // Chart Data: Bookings over last 7 days
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = Booking::whereDate('created_at', $date)->count();
            $chartData[] = [
                'day' => now()->subDays($i)->format('D'),
                'count' => $count
            ];
        }

        return view('admin.dashboard', compact('stats', 'recentBookings', 'upcomingEvents', 'chartData'));
    }
}
