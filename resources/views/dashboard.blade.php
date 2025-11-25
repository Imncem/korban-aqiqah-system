{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-2xl leading-tight text-slate-900">
                    Korban & Aqiqah Dashboard
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    Selamat datang, <span class="font-semibold">{{ auth()->user()->name }}</span>. 
                    Pilih modul yang ingin diuruskan.
                </p>
            </div>

            <div class="hidden sm:block text-right">
                <span class="text-xs uppercase tracking-wider text-slate-500">Organization</span>
                <p class="text-sm font-semibold text-slate-900 mt-0.5">
                    {{ optional(auth()->user()->organization)->name ?? 'No organization set' }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Info Banner --}}
            <div class="mb-8 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-slate-900 mb-1">SISTEM KORBAN & AQIQAH</h3>
                        <p class="text-sm text-slate-600">
                            Daftar haiwan, bahagikan slot, rekod peserta dan pantau bayaran dalam satu sistem.
                        </p>
                    </div>
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-emerald-50 border border-emerald-200 rounded-full">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-xs font-medium text-emerald-700">System Online</span>
                    </div>
                </div>
            </div>

            {{-- Module Cards (FULL CARD CLICKABLE) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- KORBAN CARD --}}
                <a href="{{ route('korban.index') }}"
                   class="block bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all">

                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 bg-rose-100 rounded-xl flex items-center justify-center text-2xl">
                                🐄
                            </div>
                            <span class="px-3 py-1 bg-rose-50 border border-rose-200 rounded-full text-xs font-semibold text-rose-700">
                                KORBAN
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 mb-2">Pengurusan Korban</h3>

                        <p class="text-sm text-slate-600 mb-4">
                            Daftar lembu / kerbau, tetapkan slot hingga 7 bahagian, dan rekod peserta serta bayaran.
                        </p>

                        <div class="space-y-2 mb-6">
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" 
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 
                                        00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 
                                        00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm text-slate-600">Papar baki slot & status penuh / belum penuh</span>
                            </div>

                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" 
                                        d="M10 18a8 8 0 100-16 8 8 0 
                                        000 16zm3.707-9.293a1 1 0 
                                        00-1.414-1.414L9 10.586 7.707 9.293a1 1 
                                        0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm text-slate-600">Sesuai untuk pengurusan Hari Raya Aidiladha</span>
                            </div>
                        </div>

                        <span class="mt-2 inline-flex items-center text-rose-700 font-semibold text-sm">
                            Masuk Modul Korban →
                        </span>
                    </div>
                </a>

                {{-- AQIQAH CARD --}}
                <a href="{{ route('aqiqah.index') }}"
                   class="block bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all">

                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center text-2xl">
                                🐐
                            </div>
                            <span class="px-3 py-1 bg-amber-50 border border-amber-200 rounded-full text-xs font-semibold text-amber-700">
                                AQIQAH
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 mb-2">Pengurusan Aqiqah</h3>

                        <p class="text-sm text-slate-600 mb-4">
                            Daftar kambing, rekod peserta dan penerima, serta uruskan tempahan Aqiqah dengan sistematik.
                        </p>

                        <div class="space-y-2 mb-6">
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" 
                                        d="M10 18a8 8 0 100-16 8 8 0 
                                        000 16zm3.707-9.293a1 1 0 
                                        00-1.414-1.414L9 10.586 7.707 9.293a1 1 
                                        0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm text-slate-600">Sokong variasi tarikh & sesi penyembelihan</span>
                            </div>

                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" 
                                        d="M10 18a8 8 0 100-16 8 8 0 
                                        000 16zm3.707-9.293a1 1 0 
                                        00-1.414-1.414L9 10.586 7.707 9.293a1 1 
                                        0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm text-slate-600">Mudah untuk cetak senarai peserta & penerima</span>
                            </div>
                        </div>

                        <span class="mt-2 inline-flex items-center text-amber-700 font-semibold text-sm">
                            Masuk Modul Aqiqah →
                        </span>
                    </div>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>