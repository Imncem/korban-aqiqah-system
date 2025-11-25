<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-gray-800 dark:text-gray-100">
            Participants – {{ $animal->tag_label }} ({{ ucfirst($animal->ibadah_type) }})
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                    <p>
                        <span class="font-semibold">Type:</span>
                        {{ ucfirst($animal->type) }} – {{ $animal->weight_kg }} kg
                    </p>
                    <p>
                        <span class="font-semibold">Slots:</span>
                        {{ $animal->booked_slots }}/{{ $animal->total_slots }}
                        @if($animal->is_fully_booked)
                            <span class="ml-2 inline-flex px-2 py-0.5 rounded-full text-xs font-semibold
                                         bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200">
                                Fully booked
                            </span>
                        @else
                            <span class="ml-2 inline-flex px-2 py-0.5 rounded-full text-xs font-semibold
                                         bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">
                                {{ $animal->remaining_slots }} slot(s) left
                            </span>
                        @endif
                    </p>
                </div>

                <div class="space-x-2">
                    <a href="{{ url()->previous() }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold
                              border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200
                              bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                        ← Back
                    </a>

                    @if(!$animal->is_fully_booked)
                        <a href="{{ route('participants.create', $animal) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold
                                  text-white bg-indigo-600 hover:bg-indigo-700">
                            + Register participant
                        </a>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700 bg-green-100 border border-green-300 rounded px-4 py-2">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($animal->bookings->isEmpty())
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            No participants registered yet.
                        </p>
                    @else
                        <div class="grid gap-4 md:grid-cols-2">
                            @foreach ($animal->bookings as $booking)
                                @php($p = $booking->participant)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4
                                            bg-gray-50 dark:bg-gray-900/40">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <h3 class="font-semibold text-gray-900 dark:text-gray-100">
                                                {{ $p->name }}
                                            </h3>
                                            @if($p->phone)
                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                    📞 {{ $p->phone }}
                                                </p>
                                            @endif
                                            @if($p->email)
                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                    ✉️ {{ $p->email }}
                                                </p>
                                            @endif
                                        </div>

                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs
                                                     font-semibold bg-indigo-100 text-indigo-800
                                                     dark:bg-indigo-900/40 dark:text-indigo-200">
                                            {{ $booking->slots_booked }} slot(s)
                                        </span>
                                    </div>

                                    @if($p->notes)
                                        <p class="mt-3 text-xs text-gray-600 dark:text-gray-300">
                                            {{ $p->notes }}
                                        </p>
                                    @endif

                                    <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                        Payment:
                                        <span class="font-semibold">
                                            RM {{ number_format($booking->amount_paid, 2) }}
                                        </span>
                                        ({{ ucfirst($booking->payment_status) }})
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
