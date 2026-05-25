@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ringkasan keuangan bulan {{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM YYYY') }}</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="btn inline-flex items-center gap-2 bg-primary-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-700 shadow-md shadow-primary-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Transaksi
        </a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="card-hover bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm font-medium text-slate-500">Pemasukan</p>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </div>
        </div>
        <p class="text-2xl font-extrabold text-emerald-600 tracking-tight">Rp {{ number_format($income, 0, ',', '.') }}</p>
        <div class="mt-2 h-1.5 bg-slate-100 rounded-full overflow-hidden">
            @php $total = $income + $expense; @endphp
            <div class="h-full bg-emerald-500 rounded-full transition-all duration-500" style="width: {{ $total > 0 ? ($income / $total) * 100 : 50 }}%"></div>
        </div>
    </div>
    <div class="card-hover bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm font-medium text-slate-500">Pengeluaran</p>
            <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
            </div>
        </div>
        <p class="text-2xl font-extrabold text-rose-600 tracking-tight">Rp {{ number_format($expense, 0, ',', '.') }}</p>
        <div class="mt-2 h-1.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-rose-500 rounded-full transition-all duration-500" style="width: {{ $total > 0 ? ($expense / $total) * 100 : 50 }}%"></div>
        </div>
    </div>
    <div class="card-hover bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm font-medium text-slate-500">Saldo Bersih</p>
            <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125"/></svg>
            </div>
        </div>
        @php $net = $income - $expense; @endphp
        <p class="text-2xl font-extrabold tracking-tight {{ $net >= 0 ? 'text-primary-600' : 'text-rose-600' }}">Rp {{ number_format($net, 0, ',', '.') }}</p>
        <div class="mt-2 h-1.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all duration-500 {{ $net >= 0 ? 'bg-primary-500' : 'bg-rose-500' }}" style="width: {{ $total > 0 ? (abs($net) / max($income, $expense)) * 100 : 0 }}%"></div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Transaksi Terbaru</h2>
        <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-primary-600 hover:text-primary-700 inline-flex items-center gap-1">
            Lihat semua
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
        </a>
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
                @forelse ($recent as $t)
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
                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125"/></svg>
                            <p class="text-sm font-medium">Belum ada transaksi</p>
                            <p class="text-xs">Mulai catat pemasukan dan pengeluaran bisnis Anda</p>
                            <a href="{{ route('transactions.create') }}" class="mt-2 btn inline-flex items-center gap-1.5 bg-primary-600 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-primary-700">Tambah Transaksi</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
