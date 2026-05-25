@extends('layouts.app')
@section('title', 'Edit Transaksi')
@section('content')
<div class="mb-8">
    <div class="flex items-center gap-3">
        <a href="{{ route('transactions.index') }}" class="btn w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 flex items-center justify-center hover:bg-slate-50 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Edit Transaksi</h1>
            <p class="text-sm text-slate-500 mt-0.5">Perbarui detail transaksi</p>
        </div>
    </div>
</div>

@if ($transaction->ocrSucceeded())
<div class="max-w-2xl mx-auto mb-6">
    <div class="bg-primary-50 border border-primary-200 rounded-2xl p-5">
        <div class="flex items-center gap-2 mb-3">
            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-semibold text-sm text-primary-800">Hasil OCR Nota</span>
            <span class="text-xs text-primary-500 ml-auto">Diproses {{ $transaction->ocr_processed_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
            <div>
                <p class="text-xs text-primary-400 font-medium">Tipe</p>
                <p class="font-semibold text-primary-800">{{ $transaction->ocr_data['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</p>
            </div>
            <div>
                <p class="text-xs text-primary-400 font-medium">Nominal</p>
                <p class="font-semibold text-primary-800 font-mono">Rp {{ number_format($transaction->ocr_data['amount'], 0, ',', '.') }}</p>
            </div>
            <div class="col-span-2">
                <p class="text-xs text-primary-400 font-medium">Keterangan</p>
                <p class="font-semibold text-primary-800">{{ $transaction->ocr_data['description'] }}</p>
            </div>
        </div>
        <p class="text-xs text-primary-400 mt-2">Data hasil pembacaan nota. Verifikasi dan edit jika perlu.</p>
    </div>
</div>
@elseif ($transaction->ocrFailed())
<div class="max-w-2xl mx-auto mb-6">
    <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 flex items-center gap-3">
        <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
        <div>
            <p class="text-sm font-semibold text-rose-800">OCR gagal membaca nota</p>
            <p class="text-xs text-rose-600">Silakan isi data secara manual atau upload ulang nota dengan kualitas lebih baik.</p>
        </div>
    </div>
</div>
@elseif ($transaction->note_image && !$transaction->isOcrProcessed())
<div class="max-w-2xl mx-auto mb-6">
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-center gap-3">
        <svg class="w-5 h-5 text-amber-500 shrink-0 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
        <div>
            <p class="text-sm font-semibold text-amber-800">OCR sedang diproses</p>
            <p class="text-xs text-amber-600">Nota sedang dibaca oleh sistem. Refresh halaman untuk melihat hasil.</p>
        </div>
    </div>
</div>
@endif

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
        <form action="{{ route('transactions.update', $transaction) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tipe Transaksi</label>
                    <div class="flex gap-3">
                        <label class="flex-1 relative">
                            <input type="radio" name="type" value="income" class="peer sr-only" {{ old('type', $transaction->type) === 'income' ? 'checked' : '' }} required>
                            <div class="flex items-center justify-center gap-2 w-full px-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-600 font-medium text-sm cursor-pointer peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 hover:border-slate-300 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                Pemasukan
                            </div>
                        </label>
                        <label class="flex-1 relative">
                            <input type="radio" name="type" value="expense" class="peer sr-only" {{ old('type', $transaction->type) === 'expense' ? 'checked' : '' }} required>
                            <div class="flex items-center justify-center gap-2 w-full px-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-600 font-medium text-sm cursor-pointer peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700 hover:border-slate-300 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                                Pengeluaran
                            </div>
                        </label>
                    </div>
                    @error('type') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nominal (Rp)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-slate-400 font-semibold text-sm">Rp</span>
                        </div>
                        <input type="number" name="amount" step="0.01" required
                            class="w-full pl-12 pr-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-700 font-mono font-medium text-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-100 outline-none transition-all"
                            value="{{ old('amount', $transaction->amount) }}" placeholder="0">
                    </div>
                    @error('amount') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Keterangan</label>
                    <input type="text" name="description" maxlength="255" required
                        class="w-full px-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-700 text-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-100 outline-none transition-all"
                        value="{{ old('description', $transaction->description) }}" placeholder="Deskripsi transaksi...">
                    @error('description') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal</label>
                    <input type="date" name="date" required
                        class="w-full px-4 py-3.5 rounded-xl border-2 border-slate-200 bg-white text-slate-700 text-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-100 outline-none transition-all"
                        value="{{ old('date', $transaction->date->format('Y-m-d')) }}">
                    @error('date') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Nota <span class="text-slate-400 font-normal">(opsional)</span></label>
                    @if ($transaction->note_image)
                        <div class="mb-3 flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-slate-600">Nota saat ini: </span>
                            <a href="{{ asset('storage/' . $transaction->note_image) }}" target="_blank" class="text-primary-600 hover:text-primary-700 font-semibold">Lihat</a>
                        </div>
                    @endif
                    <div class="relative">
                        <input type="file" name="note_image" accept="image/*"
                            class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 bg-white text-slate-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 focus:border-primary-500 focus:ring-2 focus:ring-primary-100 outline-none transition-all cursor-pointer">
                    </div>
                    @error('note_image') <p class="text-rose-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                    <button type="submit" class="btn inline-flex items-center gap-2 bg-primary-600 text-white px-6 py-3 rounded-xl text-sm font-semibold hover:bg-primary-700 shadow-md shadow-primary-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
                        Update Transaksi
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
