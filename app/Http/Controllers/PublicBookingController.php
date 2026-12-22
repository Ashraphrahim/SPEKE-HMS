<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PublicBookingController
{
    public function home()
    {
        $rooms = DB::table('rooms')->whereNotIn(DB::raw('LOWER(status)'), ['maintenance', 'out_of_service'])->orderBy('rate')->get();
        return view('public.stay', compact('rooms'));
    }

    public function bookingForm(Request $request)
    {
        $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
        ]);
        $rooms = $this->availableRooms($request->check_in, $request->check_out);
        return view('public.booking', [
            'rooms' => $rooms,
            'checkIn' => $request->check_in,
            'checkOut' => $request->check_out,
            'selectedRoom' => $request->query('room'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'guest_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:160'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'adults' => ['required', 'integer', 'min:1', 'max:10'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ]);

        $reference = 'SPK-' . strtoupper(Str::random(8));
        $reservationId = DB::transaction(function () use ($data, $reference) {
            $room = DB::table('rooms')->where('id', $data['room_id'])->lockForUpdate()->first();
            if (!$room || in_array(strtolower($room->status), ['maintenance', 'out_of_service'], true)) {
                throw ValidationException::withMessages(['room_id' => 'This room is not available for online booking. Please choose another room.']);
            }

            $conflict = DB::table('reservations')
                ->where('room_number', $room->room_number)
                ->whereNotIn(DB::raw('LOWER(status)'), ['cancelled', 'canceled', 'rejected'])
                ->whereDate('check_in', '<', $data['check_out'])
                ->whereDate('check_out', '>', $data['check_in'])
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages(['room_id' => 'Sorry, this room has just been reserved for those dates. Please choose another room or dates.']);
            }

            $nights = Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out']));
            $guestId = DB::table('guests')->insertGetId([
                'full_name' => $data['guest_name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return DB::table('reservations')->insertGetId([
                'guest_name' => $data['guest_name'],
                'room_number' => $room->room_number,
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'adults' => $data['adults'],
                'status' => 'pending',
                'total_amount' => $room->rate * $nights,
                'booking_reference' => $reference,
                'source' => 'website',
                'guest_id' => $guestId,
                'special_requests' => $data['special_requests'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('public.booking.confirmation', ['reference' => $reference]);
    }

    public function confirmation(string $reference)
    {
        $reservation = DB::table('reservations')->where('booking_reference', $reference)->first();
        abort_unless($reservation, 404);
        return view('public.confirmation', compact('reservation'));
    }

    private function availableRooms(string $checkIn, string $checkOut)
    {
        return DB::table('rooms')
            ->whereNotIn(DB::raw('LOWER(status)'), ['maintenance', 'out_of_service'])
            ->whereNotExists(function ($query) use ($checkIn, $checkOut) {
                $query->select(DB::raw(1))->from('reservations')
                    ->whereColumn('reservations.room_number', 'rooms.room_number')
                    ->whereNotIn(DB::raw('LOWER(reservations.status)'), ['cancelled', 'canceled', 'rejected'])
                    ->whereDate('reservations.check_in', '<', $checkOut)
                    ->whereDate('reservations.check_out', '>', $checkIn);
            })
            ->orderBy('rate')->get();
    }
}
