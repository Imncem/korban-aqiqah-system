<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Add Payment – Slot #{{ $slot->slot_number }} ({{ $animal->tag_label }})
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow sm:rounded-xl p-6 space-y-6">

                @if ($errors->any())
                    <div class="rounded-md bg-red-50 dark:bg-red-900/40 border border-red-300 dark:border-red-600 p-4">
                        <ul class="list-disc list-inside text-red-700 dark:text-red-200 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('payments.store', $slot) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                            Amount (RM)
                        </label>
                        <input type="number" step="0.01" name="amount"
                               class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                      bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                      focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                               value="{{ old('amount') }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                            Payment Reference (optional)
                        </label>
                        <input type="text" name="payment_ref"
                               class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                      bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                      focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                               value="{{ old('payment_ref') }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                            Paid At (optional)
                        </label>
                        <input type="datetime-local" name="paid_at"
                               class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                      bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                      focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                               value="{{ old('paid_at') }}">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Leave empty to use current time.
                        </p>
                    </div>

                    <div class="flex justify-between items-center pt-2">
                        <a href="{{ route('payments.index', $slot) }}"
                           class="inline-flex items-center px-4 py-2 rounded-md border
                                  border-gray-300 dark:border-gray-600 text-sm
                                  text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800
                                  hover:bg-gray-50 dark:hover:bg-gray-700">
                            Cancel
                        </a>

                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium
                                       text-white bg-indigo-600 hover:bg-indigo-700
                                       focus:outline-none focus:ring-2 focus:ring-offset-2
                                       focus:ring-indigo-500 dark:focus:ring-offset-gray-900">
                            Save Payment
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
