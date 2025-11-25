<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Payments for Slot #{{ $slot->slot_number }} – {{ $animal->tag_label }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow sm:rounded-xl p-6 space-y-4">

                @if (session('status'))
                    <div class="rounded-md bg-emerald-50 dark:bg-emerald-900/40 border border-emerald-200 dark:border-emerald-700 px-4 py-2 text-sm text-emerald-800 dark:text-emerald-100">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="flex justify-between items-center text-sm text-gray-600 dark:text-gray-300">
                    <div>
                        <div>Participant: <span class="font-medium">{{ $slot->name ?? '-' }}</span></div>
                        <div>Current collected: RM {{ number_format($slot->accumulated_amount ?? 0, 2) }}</div>
                    </div>
                    <a href="{{ route('payments.create', $slot) }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold
                              text-white bg-indigo-600 hover:bg-indigo-700">
                        + Add payment
                    </a>
                </div>

                @if ($payments->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        No payments recorded yet for this slot.
                    </p>
                @else
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-left">
                                <th class="py-2 px-2">Date</th>
                                <th class="py-2 px-2">Amount (RM)</th>
                                <th class="py-2 px-2">Reference</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($payments as $payment)
                                <tr>
                                    <td class="py-2 px-2">
                                        {{ $payment->paid_at?->format('d M Y, h:i A') ?? '-' }}
                                    </td>
                                    <td class="py-2 px-2">
                                        {{ number_format($payment->amount, 2) }}
                                    </td>
                                    <td class="py-2 px-2">
                                        {{ $payment->payment_ref ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <div class="pt-4">
                    <a href="{{ route('slots.index', $animal) }}"
                       class="inline-flex items-center px-4 py-2 rounded-md border
                              border-gray-300 dark:border-gray-600 text-sm
                              text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800
                              hover:bg-gray-50 dark:hover:bg-gray-700">
                        Back to Slots
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
