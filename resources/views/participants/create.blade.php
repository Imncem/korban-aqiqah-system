{{-- resources/views/participants/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
    <h2 class="font-semibold text-xl leading-tight text-slate-900 dark:text-slate-100 drop-shadow-sm">
        Register Participant – {{ $animal->tag_label }}
    </h2>
</x-slot>



    <div class="py-10 bg-slate-100 dark:bg-slate-950">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            {{-- Dark card --}}
            <div class="bg-slate-950 border border-slate-800 shadow-xl sm:rounded-2xl">
                <div class="p-8 space-y-8 text-slate-100">

                    {{-- Animal info --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="space-y-1 text-sm text-slate-300">
                            <p>
                                <span class="font-semibold text-slate-100">Animal:</span>
                                {{ ucfirst($animal->type) }} – {{ $animal->weight_kg }} kg
                            </p>
                            <p>
                                <span class="font-semibold text-slate-100">Slots left:</span>
                                {{ $animal->remaining_slots }}
                            </p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                     bg-indigo-900/40 border border-indigo-500/40 text-indigo-100">
                            New participant
                        </span>
                    </div>

                    {{-- Validation errors --}}
                    @if ($errors->any())
                        <div class="rounded-lg bg-red-900/40 border border-red-600 p-4">
                            <ul class="list-disc list-inside text-red-100 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('participants.store', $animal) }}" class="space-y-6">
                        @csrf

                        {{-- Name --}}
                        <div class="form-float-group w-full">
                            <input
                                id="name"
                                type="text"
                                name="name"
                                required
                                placeholder="Name"
                                value="{{ old('name') }}"
                                class="form-float-field w-full @error('name') ring-1 ring-red-500 @enderror"
                            >
                            <label for="name" class="form-float-label">
                                Name
                            </label>
                            @error('name')
                                <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Phone & Email --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-float-group w-full">
                                <input
                                    id="phone"
                                    type="text"
                                    name="phone"
                                    placeholder="Phone"
                                    value="{{ old('phone') }}"
                                    class="form-float-field w-full @error('phone') ring-1 ring-red-500 @enderror"
                                >
                                <label for="phone" class="form-float-label">
                                    Phone
                                </label>
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-float-group w-full">
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    placeholder="Email"
                                    value="{{ old('email') }}"
                                    class="form-float-field w-full @error('email') ring-1 ring-red-500 @enderror"
                                >
                                <label for="email" class="form-float-label">
                                    Email
                                </label>
                                @error('email')
                                    <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Notes --}}
                        <div class="form-float-group w-full">
                            <textarea
                                id="notes"
                                name="notes"
                                rows="3"
                                placeholder="Notes (optional)"
                                class="form-float-field w-full resize-none align-top py-3 @error('notes') ring-1 ring-red-500 @enderror"
                            >{{ old('notes') }}</textarea>
                            <label for="notes" class="form-float-label">
                                Notes (optional)
                            </label>
                            @error('notes')
                                <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Slots & Amount --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-float-group w-full">
                                <input
                                    id="slots_booked"
                                    type="number"
                                    name="slots_booked"
                                    min="1"
                                    max="{{ $animal->remaining_slots }}"
                                    placeholder="Slots booked"
                                    value="{{ old('slots_booked', 1) }}"
                                    class="form-float-field w-full @error('slots_booked') ring-1 ring-red-500 @enderror"
                                >
                                <label for="slots_booked" class="form-float-label">
                                    Slots booked
                                </label>
                                @error('slots_booked')
                                    <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-float-group w-full">
                                <input
                                    id="amount_paid"
                                    type="number"
                                    name="amount_paid"
                                    min="0"
                                    step="1"
                                    placeholder="Amount paid (RM)"
                                    value="{{ old('amount_paid') }}"
                                    class="form-float-field w-full @error('amount_paid') ring-1 ring-red-500 @enderror"
                                >
                                <label for="amount_paid" class="form-float-label">
                                    Amount paid (RM)
                                </label>
                                @error('amount_paid')
                                    <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex justify-between pt-4">
                            <a href="{{ route('participants.index', $animal) }}"
                               class="inline-flex items-center px-4 py-2 rounded-md border border-slate-600
                                      text-sm text-slate-200 bg-slate-900 hover:bg-slate-800">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium
                                           text-white bg-indigo-600 hover:bg-indigo-700
                                           focus:outline-none focus:ring-2 focus:ring-offset-2
                                           focus:ring-indigo-500 focus:ring-offset-slate-950">
                                Save participant
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
