@extends('layouts.app')
@section('title', 'Laporan Bulanan')
@section('content')
@php
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $prevMonth = $month == 1 ? 12 : $month - 1;
    $prevYear = $month == 1 ? $year - 1 : $year;
    $nextMonth = $month == 12 ? 1 : $month + 1;
    $nextYear = $month == 12 ? $year + 1 : $year;
    $netAmount = $income - $expense;
@endphp
<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Bulanan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Rekap pemasukan dan pengeluaran per bulan</p>
        </div>
        <div class="flex items-center gap-2 bg-white rounded-2xl px-4 py-2 shadow-sm border border-slate-100">
            <a href="?month={{ $prevMonth }}&year={{ $prevYear }}" class="btn w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center hover:bg-slate-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </a>
            <div class="min-w-[130px] text-center">
                <p class="font-bold text-slate-800 text-sm">{{ $months[$month] }}</p>
                <p class="text-xs text-slate-400 -mt-0.5">{{ $year }}</p>
            </div>
            <a href="?month={{ $nextMonth }}&year={{ $nextYear }}" class="btn w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center hover:bg-slate-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="card-hover bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm font-medium text-slate-500">Total Pemasukan</p>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </div>
        </div>
        <p class="text-2xl font-extrabold text-emerald-600 tracking-tight">Rp {{ number_format($income, 0, ',', '.') }}</p>
    </div>
    <div class="card-hover bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm font-medium text-slate-500">Total Pengeluaran</p>
            <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
            </div>
        </div>
        <p class="text-2xl font-extrabold text-rose-600 tracking-tight">Rp {{ number_format($expense, 0, ',', '.') }}</p>
    </div>
    <div class="card-hover bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm font-medium text-slate-500">Laba / Rugi</p>
            <div class="w-10 h-10 rounded-xl {{ $netAmount >= 0 ? 'bg-primary-50' : 'bg-rose-50' }} flex items-center justify-center">
                @if ($netAmount >= 0)
                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                @else
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6L9 12.75l4.286-4.286a11.948 11.948 0 014.306 6.43l.776 2.898m0 0l3.182-5.511m-3.182 5.51l-5.511-3.181"/></svg>
                @endif
            </div>
        </div>
        <p class="text-2xl font-extrabold tracking-tight {{ $netAmount >= 0 ? 'text-primary-600' : 'text-rose-600' }}">
            {{ $netAmount >= 0 ? '+' : '' }}Rp {{ number_format($netAmount, 0, ',', '.') }}
        </p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Daftar Transaksi</h2>
        <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-lg">{{ $transactions->count() }} transaksi</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-left">
                    <th class="px-6 py-3.5 font-semibold text-slate-500 text-xs uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3.5 font-semibold text-slate-500 text-xs uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-3.5 font-semibold text-slate-500 text-xs uppercase tracking-wider">Keterangan</th>
                    <th class="px-6 py-3.5 font-semibold text-slate-500 text-xs uppercase tracking-wider text-right">Nominal</th>
                    <th class="px-6 py-3.5 font-semibold text-slate-500 text-xs uppercase tracking-wider">Nota</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($transactions as $t)
                <tr class="table-row">
                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">{{ $t->date?->format('d/m/Y') ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if ($t->type === 'income')
                            <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-lg">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                Pemasukan
                            </span>
                        @elseif ($t->type === 'expense')
                            <span class="inline-flex items-center gap-1 bg-rose-50 text-rose-700 text-xs font-semibold px-2.5 py-1 rounded-lg">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                                Pengeluaran
                            </span>
                        @else
                            <span class="text-slate-300 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-slate-700 max-w-xs truncate">{{ $t->description ?: '-' }}</td>
                    <td class="px-6 py-4 text-right font-mono font-medium {{ $t->type === 'income' ? 'text-emerald-600' : ($t->type === 'expense' ? 'text-rose-600' : 'text-slate-400') }}">
                        @if ($t->type === 'income')+@elseif ($t->type === 'expense')-@endif
                        Rp {{ number_format($t->amount ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        @if ($t->note_image)
                            <div class="flex flex-col gap-1">
                                <a href="{{ asset('storage/' . $t->note_image) }}" target="_blank" class="inline-flex items-center gap-1 text-primary-600 hover:text-primary-700 text-xs font-semibold">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Lihat
                                </a>
                                @if ($t->ocrFailed())
                                    <span class="inline-flex items-center gap-1 text-xs text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md w-fit">OCR gagal</span>
                                @elseif ($t->ocrSucceeded())
                                    <span class="inline-flex items-center gap-1 text-xs text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md w-fit">OCR selesai</span>
                                @elseif ($t->note_image && !$t->isOcrProcessed())
                                    <span class="inline-flex items-center gap-1 text-xs text-amber-600 bg-amber-50 px-2 py-0.5 rounded-md w-fit">
                                        <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                        Diproses
                                    </span>
                                @endif
                            </div>
                        @else
                            <span class="text-slate-300 text-xs">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center gap-2 text-slate-400">
                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                            <p class="text-sm font-medium">Tidak ada transaksi</p>
                            <p class="text-xs">Belum ada catatan keuangan di bulan ini</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
