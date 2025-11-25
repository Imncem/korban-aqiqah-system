<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Slots for {{ $animal->tag_label }} ({{ ucfirst($animal->ibadah_type) }})
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg border border-gray-200 dark:border-gray-700">
                {{-- Top summary --}}
                <div class="px-6 py-4 flex justify-between items-center">
                    <div class="space-y-1 text-sm text-gray-600 dark:text-gray-300">
                        <div>
                            Organization:
                            <span class="font-semibold">
                                {{ optional($animal->organization)->name ?? '-' }}
                            </span>
                        </div>
                        <div>
                            Type: <span class="font-medium">{{ $animal->type }}</span>
                            • Total slots: <span class="font-medium">{{ $animal->total_slots }}</span>
                        </div>
                        <div>
                            Ibadah: <span class="font-medium capitalize">{{ $animal->ibadah_type }}</span>
                        </div>
                    </div>

                    <a href="{{ $animal->ibadah_type === 'aqiqah' ? route('aqiqah.index') : route('korban.index') }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium
                              border border-gray-300 dark:border-gray-600
                              text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800
                              hover:bg-gray-50 dark:hover:bg-gray-700">
                        Back to {{ ucfirst($animal->ibadah_type) }} list
                    </a>
                </div>

                {{-- Status message --}}
                @if (session('status'))
                    <div class="px-6 pb-2 text-sm text-emerald-600 dark:text-emerald-400">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Table --}}
                <div class="px-6 pb-6 overflow-x-auto">
                    @if ($slots->isEmpty())
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            No slots found for this animal.
                        </p>
                    @else
                        <table class="min-w-full text-sm">
                            <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-left">
                                <th class="py-3 px-2 font-semibold text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide">
                                    Slot #
                                </th>
                                <th class="py-3 px-2 font-semibold text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide">
                                    Name
                                </th>
                                <th class="py-3 px-2 font-semibold text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide">
                                    Contact
                                </th>
                                <th class="py-3 px-2 font-semibold text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide">
                                    Email
                                </th>
                                <th class="py-3 px-2 font-semibold text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide">
                                    Amount (RM)
                                </th>
                                <th class="py-3 px-2 font-semibold text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide">
                                    Status
                                </th>
                                <th class="py-3 px-2 text-right font-semibold text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide">
                                    Actions
                                </th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($slots as $slot)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/70 transition-colors">
                                    <td class="py-2.5 px-2 font-semibold text-gray-900 dark:text-gray-50">
                                        {{ $slot->slot_number }}
                                    </td>

                                    <td class="py-2.5 px-2 text-gray-800 dark:text-gray-200">
                                        {{ $slot->name ?? '-' }}
                                    </td>

                                    <td class="py-2.5 px-2 text-gray-800 dark:text-gray-200">
                                        {{ $slot->contact ?? '-' }}
                                    </td>

                                    <td class="py-2.5 px-2 text-gray-800 dark:text-gray-200">
                                        {{ $slot->email ?? '-' }}
                                    </td>

                                    {{-- Amount column (you can later switch to $slot->total_paid if you like) --}}
                                    <td class="py-2.5 px-2 text-gray-800 dark:text-gray-200">
                                        RM {{ number_format($slot->accumulated_amount ?? 0, 2) }}

                                        <div class="mt-1 text-xs">
                                            <a href="{{ route('payments.index', $slot) }}"
                                               class="text-indigo-600 dark:text-indigo-300 hover:underline">
                                                View payments
                                            </a>
                                        </div>
                                    </td>

                                    {{-- Status --}}
                                    <td class="py-2.5 px-2">
                                        @php
                                            $badgeClasses = match($slot->status) {
                                                'available' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100',
                                                'booked'    => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
                                                'paid'      => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200',
                                                'completed' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-200',
                                                default     => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $badgeClasses }}">
                                            {{ ucfirst($slot->status) }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="py-2.5 px-2 text-right">
                                        <div class="inline-flex gap-2">
                                            <a href="{{ route('slots.edit', $slot) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold
                                                      border border-indigo-500 text-indigo-600 dark:text-indigo-300
                                                      hover:bg-indigo-50 dark:hover:bg-indigo-900/30">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
