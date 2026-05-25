@extends('layouts.app')
@section('title', 'Tambah Transaksi')
@section('content')
<div class="mb-8">
    <div class="flex items-center gap-3">
        <a href="{{ route('transactions.index') }}" class="btn w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 flex items-center justify-center hover:bg-slate-50 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tambah Transaksi</h1>
            <p class="text-sm text-slate-500 mt-0.5">Catat pemasukan atau pengeluaran baru</p>
        </div>
    </div>
</div>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
        <form action="{{ route('transactions.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-6">

                <div class="bg-primary-50 border border-primary-200 rounded-2xl p-5 mb-2">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-primary-800">Upload Nota untuk OCR Otomatis</p>
                            <p class="text-xs text-primary-600 mt-1">Cukup upload foto nota, sistem akan membaca dan mengisi nominal, keterangan, dan tanggal secara otomatis.</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Nota</label>
                    <div class="relative">
                        <input type="file" name="note_image" accept="image/*"
                            class="w-full px-4 py-3 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 text-slate-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 focus:border-primary-500 focus:ring-2 focus:ring-primary-100 outline-none transition-all cursor-pointer">
                    </div>
                    @error('note_image') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-200"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="bg-white px-3 text-slate-400 font-medium">Atau isi manual</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tipe Transaksi <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <div class="flex gap-3">
                        <label class="flex-1 relative">
                            <input type="radio" name="type" value="income" class="peer sr-only" {{ old('type') === 'income' ? 'checked' : '' }}>
                            <div class="flex items-center justify-center gap-2 w-full px-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-600 font-medium text-sm cursor-pointer peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 hover:border-slate-300 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                Pemasukan
                            </div>
                        </label>
                        <label class="flex-1 relative">
                            <input type="radio" name="type" value="expense" class="peer sr-only" {{ old('type') === 'expense' ? 'checked' : '' }}>
                            <div class="flex items-center justify-center gap-2 w-full px-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-600 font-medium text-sm cursor-pointer peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700 hover:border-slate-300 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                                Pengeluaran
                            </div>
                        </label>
                    </div>
                    @error('type') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nominal (Rp) <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-slate-400 font-semibold text-sm">Rp</span>
                        </div>
                        <input type="number" name="amount" step="0.01"
                            class="w-full pl-12 pr-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-700 font-mono font-medium text-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-100 outline-none transition-all"
                            value="{{ old('amount') }}" placeholder="0 (akan diisi otomatis dari OCR)">
                    </div>
                    @error('amount') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Keterangan <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <input type="text" name="description" maxlength="255"
                        class="w-full px-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-700 text-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-100 outline-none transition-all"
                        value="{{ old('description') }}" placeholder="Akan diisi otomatis dari OCR">
                    @error('description') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <input type="date" name="date"
                        class="w-full px-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-700 text-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-100 outline-none transition-all"
                        value="{{ old('date', date('Y-m-d')) }}">
                    @error('date') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                    <button type="submit" class="btn inline-flex items-center gap-2 bg-primary-600 text-white px-6 py-3 rounded-xl text-sm font-semibold hover:bg-primary-700 shadow-md shadow-primary-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        Simpan Transaksi
                    </button>
                    <a href="{{ route('transactions.index') }}" class="btn inline-flex items-center gap-2 bg-white text-slate-600 px-6 py-3 rounded-xl text-sm font-semibold border-2 border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-all">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
