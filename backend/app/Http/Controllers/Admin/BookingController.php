<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', '');
        $q = trim((string) $request->query('q', ''));

        $like = config('database.default') === 'pgsql' ? 'ilike' : 'like';

        $bookings = Booking::with(['user', 'schedule.route', 'schedule.bus', 'pickupStop', 'dropoffStop', 'seats'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q, $like) {
                $sub->where('booking_code', $like, "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', $like, "%{$q}%")->orWhere('phone', $like, "%{$q}%"))
                    ->orWhereHas('seats', fn ($s) => $s->where('passenger_name', $like, "%{$q}%"));
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status', 'q'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'schedule.route', 'schedule.bus', 'pickupStop', 'dropoffStop', 'seats']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending_payment,paid,checked_in,expired,cancelled'],
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', "Status booking {$booking->booking_code} diubah menjadi {$validated['status']}.");
    }
}
