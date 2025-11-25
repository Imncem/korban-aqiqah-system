<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Participant;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParticipantController extends Controller
{
    /**
     * List participants for one animal.
     */
    public function index(Animal $animal)
    {
        $animal->load(['bookings.participant']);

        return view('participants.index', [
            'animal' => $animal,
        ]);
    }

    /**
     * Show add-participant form for this animal.
     */
    public function create(Animal $animal)
    {
        // We only allow adding if not fully booked
        abort_if($animal->is_fully_booked, 403, 'This animal is fully booked.');

        return view('participants.create', [
            'animal' => $animal,
        ]);
    }

    /**
     * Store participant + booking.
     */
    public function store(Request $request, Animal $animal)
    {
        // Basic validation
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'nullable|string|max:50',
            'email'        => 'nullable|email|max:255',
            'notes'        => 'nullable|string|max:1000',
            'slots_booked' => 'required|integer|min:1',
            'amount_paid'  => 'nullable|integer|min:0',
        ]);

        // Check slot availability
        if ($data['slots_booked'] > $animal->remaining_slots) {
            return back()
                ->withInput()
                ->withErrors([
                    'slots_booked' => "Only {$animal->remaining_slots} slot(s) left for this animal.",
                ]);
        }

        // 🔐 Make sure organization_id is NEVER null
        $user = Auth::user();
        $organizationId = $animal->organization_id
            ?? ($user ? $user->organization_id : null)
            ?? 1; // fallback (e.g. Masjid Al-Iman)

        // Create participant for this organization
        $participant = Participant::create([
            'organization_id' => $organizationId,
            'name'            => $data['name'],
            'full_name'       => $data['name'],          // fill full_name as well
            'phone'           => $data['phone'] ?? null,
            'email'           => $data['email'] ?? null,
            'notes'           => $data['notes'] ?? null,
        ]);

        // Create booking
        Booking::create([
            'animal_id'      => $animal->id,
            'participant_id' => $participant->id,
            'slots_booked'   => $data['slots_booked'],
            'amount_paid'    => $data['amount_paid'] ?? 0,
            'payment_status' => 'unpaid', // you can adjust later
        ]);

        return redirect()
            ->route('participants.index', $animal)
            ->with('status', 'Participant registered successfully.');
    }
}
