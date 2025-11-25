<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Slot;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * List all payments for a slot.
     */
    public function index(Slot $slot)
    {
        $slot->load(['animal', 'payments']);

        return view('payments.index', [
            'slot'     => $slot,
            'animal'   => $slot->animal,
            'payments' => $slot->payments()->orderByDesc('paid_at')->get(),
        ]);
    }

    /**
     * Show form to add a new payment for a slot.
     */
    public function create(Slot $slot)
    {
        $slot->load('animal');

        return view('payments.create', [
            'slot'   => $slot,
            'animal' => $slot->animal,
        ]);
    }

    /**
     * Store a new payment and update slot's accumulated_amount.
     */
    public function store(Request $request, Slot $slot)
    {
        $data = $request->validate([
            'amount'      => 'required|numeric|min:0.01',
            'payment_ref' => 'nullable|string|max:255',
            'paid_at'     => 'nullable|date',
        ]);

        if (empty($data['paid_at'])) {
            $data['paid_at'] = now();
        }

        $data['slot_id'] = $slot->id;

        Payment::create($data);

        // Recalculate slot accumulated_amount from payments
        $slot->accumulated_amount = $slot->payments()->sum('amount');
        // If fully paid, you can auto-set status
        if ($slot->accumulated_amount >= ($slot->animal->price_per_slot ?? 0)) {
            $slot->status = 'paid';
        } elseif ($slot->accumulated_amount > 0 && $slot->status === 'available') {
            $slot->status = 'booked';
        }
        $slot->save();

        return redirect()
            ->route('payments.index', $slot)
            ->with('status', 'Payment recorded successfully.');
    }
}
