<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ $ibadah === 'aqiqah' ? __('Add Aqiqah Livestock') : __('Add Korban Livestock') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700
                       shadow sm:rounded-xl p-6 sm:p-8 space-y-6">

                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">
                    Livestock Details
                </h3>

                @if ($errors->any())
                    <div class="rounded-md bg-red-50 dark:bg-red-900/40 border border-red-300 dark:border-red-600 p-4">
                        <ul class="list-disc list-inside text-red-700 dark:text-red-200 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('livestock.store') }}" class="space-y-6">
                    @csrf

                    {{-- ibadah_type (hidden: korban / aqiqah) --}}
                    <input type="hidden" name="ibadah_type" value="{{ $ibadah }}">

                    {{-- Livestock Type (from livestock_types table) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                            Livestock Type
                        </label>
                        <select name="livestock_type_id"
                                required
                                class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                       bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                       focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            <option value="">-- Select type --</option>
                            @foreach ($livestockTypes as $type)
                                <option value="{{ $type->id }}" @selected(old('livestock_type_id') == $type->id)>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Example: Lembu Korban, Kambing Aqiqah, etc.
                        </p>
                    </div>

                    {{-- Tag label (e.g. Lembu 1) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                            Tag / Label (contoh: Lembu 1)
                        </label>
                        <input type="text" name="tag_label"
                               class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                      bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                      focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                               value="{{ old('tag_label') }}">
                    </div>

                    {{-- Age & Weight --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Age --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                Age (months)
                            </label>
                            <input type="number" name="age_months" min="0"
                                   class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                          bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                          focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                   value="{{ old('age_months') }}">
                        </div>

                        {{-- Weight --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                Weight (kg)
                            </label>
                            <input type="number" step="0.1" name="weight_kg"
                                   class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                          bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                          focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                   value="{{ old('weight_kg') }}">
                        </div>
                    </div>

                    {{-- Slots & Prices --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        {{-- Total slots --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                Total Slots
                            </label>
                            <input type="number" name="total_slots" min="1" max="99"
                                   class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                          bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                          focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                   value="{{ old('total_slots', 7) }}">
                        </div>

                        {{-- Price full animal --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                Price (full animal) – RM
                            </label>
                            <input type="number" step="0.01" name="price_full"
                                   class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                          bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                          focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                   value="{{ old('price_full') }}">
                        </div>

                        {{-- Price per slot --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                Price per Slot – RM
                            </label>
                            <input type="number" step="0.01" name="price_per_slot"
                                   class="block w-full rounded-md border-gray-300 dark:border-gray-700
                                          bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100
                                          focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                   value="{{ old('price_per_slot') }}">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ $ibadah === 'aqiqah' ? route('aqiqah.index') : route('korban.index') }}"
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
                            Save Livestock
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
