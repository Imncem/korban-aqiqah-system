<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500 dark:text-slate-400">
                    Livestock Management
                </p>

                <h2 class="mt-1 font-semibold text-2xl leading-tight text-slate-900 dark:text-slate-50">
                    @if($ibadah === 'all')
                        All Livestock
                    @else
                        {{ ucfirst($ibadah) }} Livestock
                    @endif
                </h2>

                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                    @if($ibadah === 'all')
                        View and manage all livestock registered under your organization.
                    @else
                        Manage animals dedicated for
                        <span class="font-medium text-slate-800 dark:text-slate-100">
                            {{ ucfirst($ibadah) }}
                        </span>.
                    @endif
                </p>
            </div>

            <div class="flex flex-col items-end gap-2">
                <span
                    class="inline-flex items-center rounded-full border border-slate-200 dark:border-slate-700
                           bg-slate-50 dark:bg-slate-900/70 px-3 py-1 text-xs font-medium
                           text-slate-700 dark:text-slate-200">
                    @if($ibadah === 'all')
                        All Ibadah
                    @else
                        {{ ucfirst($ibadah) }}
                    @endif
                </span>

                @if($ibadah !== 'all')
                    <a href="{{ route('livestock.create', ['ibadah' => $ibadah]) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold
                              uppercase tracking-widest shadow-sm
                              bg-indigo-600 text-white hover:bg-indigo-500
                              focus:outline-none focus:ring-2 focus:ring-indigo-500
                              focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900">
                        <span class="text-base leading-none">＋</span>
                        <span>Add {{ ucfirst($ibadah) }} Livestock</span>
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 dark:bg-slate-950 min-h-[calc(100vh-4rem)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Success Message --}}
            @if (session('status'))
                <div
                    class="rounded-xl border border-emerald-200 dark:border-emerald-700
                           bg-emerald-50 dark:bg-emerald-900/30
                           px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Top info row --}}
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    Organization:
                    <span class="font-semibold text-slate-900 dark:text-slate-100">
                        {{ optional(auth()->user()->organization)->name ?? '-' }}
                    </span>
                </p>
            </div>

            {{-- Table Card --}}
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800
                       shadow-sm sm:rounded-2xl overflow-hidden">
                <div class="p-4 sm:p-6 text-slate-900 dark:text-slate-50">

                    @if ($animals->isEmpty())
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            @if($ibadah === 'all')
                                No livestock added yet.
                            @else
                                No livestock added yet for this ibadah.
                            @endif
                        </p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr
                                        class="border-b border-slate-200 dark:border-slate-800
                                               bg-slate-50 dark:bg-slate-900/70 text-left">
                                        <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                            Tag
                                        </th>
                                        <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                            Type
                                        </th>
                                        <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                            Weight (kg)
                                        </th>
                                        <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                            Slots
                                        </th>
                                        <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                            Status
                                        </th>
                                        <th class="py-3.5 px-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                    @foreach ($animals as $animal)
                                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/70 transition-colors">
                                            <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-slate-50">
                                                {{ $animal->tag_label }}
                                            </td>
                                            <td class="py-3.5 px-4 capitalize text-slate-800 dark:text-slate-200">
                                                {{ $animal->type }}
                                            </td>
                                            <td class="py-3.5 px-4 text-slate-800 dark:text-slate-200">
                                                {{ $animal->weight_kg ?? '-' }}
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <div class="flex flex-col sm:flex-row sm:items-center sm:gap-2">
                                                    <span class="font-semibold text-slate-900 dark:text-slate-50">
                                                        {{ $animal->booked_slots }}/{{ $animal->total_slots }}
                                                    </span>

                                                    @if($animal->is_fully_booked)
                                                        <span
                                                            class="mt-1 inline-flex items-center sm:mt-0 px-2.5 py-0.5 rounded-full text-xs font-semibold
                                                                   bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-200">
                                                            Fully booked
                                                        </span>
                                                    @else
                                                        <span
                                                            class="mt-1 inline-flex items-center sm:mt-0 px-2.5 py-0.5 rounded-full text-xs font-semibold
                                                                   bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">
                                                            {{ $animal->remaining_slots }} slot(s) left
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4 capitalize text-slate-800 dark:text-slate-200">
                                                {{ $animal->status }}
                                            </td>
                                            <td class="py-3.5 px-4 text-right">
                                                <div class="inline-flex flex-wrap justify-end gap-2">
                                                    <a href="{{ route('participants.index', $animal) }}"
                                                       class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold
                                                              border border-indigo-500 text-indigo-600
                                                              hover:bg-indigo-50 dark:border-indigo-400
                                                              dark:text-indigo-300 dark:hover:bg-indigo-950/40">
                                                        View participants
                                                    </a>

                                                    @if(!$animal->is_fully_booked)
                                                        <a href="{{ route('participants.create', $animal) }}"
                                                           class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold
                                                                  text-white bg-indigo-600 hover:bg-indigo-500 shadow-sm
                                                                  focus:outline-none focus:ring-2 focus:ring-indigo-500
                                                                  focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900">
                                                            + Register participant
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
