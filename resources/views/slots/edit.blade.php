<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Edit Slot #{{ $slot->slot_number }} – {{ $slot->animal->tag_label }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow rounded-xl p-6 space-y-6">

                {{-- Status message --}}
                @if (session('status'))
                    <div class="rounded-md bg-emerald-50 border border-emerald-300 px-4 py-2 text-emerald-700 dark:bg-emerald-900/40 dark:border-emerald-700 dark:text-emerald-100">
                        {{ session('status') }}
                    </div>
                @endif

                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                    Slot Information
                </h3>

                <form method="POST" action="{{ route('slots.update', $slot) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    {{-- Name --}}
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-200">
                            Participant Name
                        </label>
                        <input type="text" name="name"
                               value="{{ old('name', $slot->name) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                      bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm
                                      focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- Contact --}}
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-200">
                            Contact Number
                        </label>
                        <input type="text" name="contact"
                               value="{{ old('contact', $slot->contact) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                      bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm
                                      focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-200">
                            Email
                        </label>
                        <input type="email" name="email"
                               value="{{ old('email', $slot->email) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                      bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm
                                      focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-200">
                            Slot Status
                        </label>
                        <select name="status"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                       bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm
                                       focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="available" {{ $slot->status === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="booked" {{ $slot->status === 'booked' ? 'selected' : '' }}>Booked</option>
                            <option value="paid" {{ $slot->status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="completed" {{ $slot->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    {{-- Amount Paid --}}
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-200">
                            Amount Collected (RM)
                        </label>
                        <input type="number" step="0.01" name="accumulated_amount"
                               value="{{ old('accumulated_amount', $slot->accumulated_amount) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                      bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm
                                      focus:ring-indigo-500 focus:border-indigo-500">

                        {{-- Link to payments --}}
                        <div class="mt-1 text-xs">
                            <a href="{{ route('payments.index', $slot) }}"
                               class="text-indigo-600 dark:text-indigo-300 hover:underline">
                                View detailed payments →
                            </a>
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex justify-between pt-4">
                        <a href="{{ route('slots.index', $slot->animal) }}"
                           class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium
                                  border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200
                                  bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                            Back
                        </a>

                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium
                                       text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm
                                       focus:outline-none focus:ring-2 focus:ring-indigo-500
                                       dark:focus:ring-offset-gray-900">
                            Save Changes
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
