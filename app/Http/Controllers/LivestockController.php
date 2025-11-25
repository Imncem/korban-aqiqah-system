<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\LivestockType;
use App\Models\Slot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LivestockController extends Controller
{
    /**
     * Korban index.
     */
    public function indexKorban()
    {
        return $this->indexByIbadah('korban');
    }

    /**
     * Aqiqah index.
     */
    public function indexAqiqah()
    {
        return $this->indexByIbadah('aqiqah');
    }

    /**
     * Optional: generic index for /livestock
     * Shows all livestock for the user's organization.
     */
    public function index()
    {
        $user = Auth::user();

        $animals = Animal::where('organization_id', $user->organization_id)
            ->with(['slots', 'owner', 'livestockType'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livestock.index', [
            'ibadah'  => 'all',
            'animals' => $animals,
        ]);
    }

    /**
     * Shared listing logic for korban & aqiqah.
     */
    protected function indexByIbadah(string $ibadah)
    {
        $this->ensureValidIbadah($ibadah);

        $user = Auth::user();

        $animals = Animal::where('organization_id', $user->organization_id)
            ->where('ibadah_type', $ibadah)
            ->with(['slots', 'owner', 'livestockType'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livestock.index', [
            'ibadah'  => $ibadah,
            'animals' => $animals,
        ]);
    }

    /**
     * Show form to add new livestock (cow/goat) for given ibadah.
     * Ibadah comes from query: /livestock/create?ibadah=korban|aqiqah
     */
    public function create(Request $request)
    {
        $ibadah = $request->query('ibadah', 'korban');
        $this->ensureValidIbadah($ibadah);

        $livestockTypes = LivestockType::orderBy('name')->get();

        return view('livestock.create', [
            'ibadah'         => $ibadah,
            'livestockTypes' => $livestockTypes,
        ]);
    }

    /**
     * Store new livestock and auto-generate slots.
     * ibadah_type comes from a hidden input in the form.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'ibadah_type'       => 'required|in:korban,aqiqah',
            'livestock_type_id' => 'required|exists:livestock_types,id',
            // 'type' is now derived from livestock_type, not user input
            'tag_label'         => 'required|string|max:100|unique:animals,tag_label',
            'weight_kg'         => 'nullable|numeric|min:0',
            'age_months'        => 'nullable|integer|min:0',
            'total_slots'       => 'required|integer|min:1|max:99',
            'price_full'        => 'required|numeric|min:0',
            'price_per_slot'    => 'required|numeric|min:0',
        ]);

        $this->ensureValidIbadah($validated['ibadah_type']);

        // Get the selected livestock type and derive the internal "type" code
        $livestockType = LivestockType::find($validated['livestock_type_id']);
        $validated['type'] = $livestockType?->code ?? strtolower($livestockType?->name ?? 'unknown');

        // System-managed fields
        $validated['organization_id'] = $user->organization_id;
        $validated['owner_id']        = $user->id;
        $validated['status']          = 'open';

        // Create the animal
        $animal = Animal::create($validated);

        // Auto-generate empty slots for this animal
        for ($i = 1; $i <= $animal->total_slots; $i++) {
            Slot::create([
                'livestock_id'       => $animal->id,
                'slot_number'        => $i,
                'name'               => null,
                'contact'            => null,
                'email'              => null,
                'accumulated_amount' => 0,
                'status'             => 'available',
            ]);
        }

        // Redirect back to the correct ibadah index
        $routeName = $animal->ibadah_type === 'aqiqah'
            ? 'aqiqah.index'
            : 'korban.index';

        return redirect()
            ->route($routeName)
            ->with('status', 'Livestock has been added with slots.');
    }

    protected function ensureValidIbadah(string $ibadah): void
    {
        abort_unless(in_array($ibadah, ['korban', 'aqiqah']), 404);
    }
}
