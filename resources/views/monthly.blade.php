@extends('layouts.app')
@section('title', 'Tracking Bulanan')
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
@endphp
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold text-gray-800">Tracking Bulanan</h1>
    <div class="flex gap-2">
        <a href="?month={{ $prevMonth }}&year={{ $prevYear }}" class="bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm hover:bg-gray-300">← {{ $months[$prevMonth] }}</a>
        <span class="px-3 py-1 font-semibold text-sm">{{ $months[$month] }} {{ $year }}</span>
        <a href="?month={{ $nextMonth }}&year={{ $nextYear }}" class="bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm hover:bg-gray-300">{{ $months[$nextMonth] }} →</a>
    </div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded shadow p-4">
        <p class="text-sm text-gray-500">Total Pemasukan</p>
        <p class="text-2xl font-bold text-green-600">Rp {{ number_format($income, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded shadow p-4">
        <p class="text-sm text-gray-500">Total Pengeluaran</p>
        <p class="text-2xl font-bold text-red-600">Rp {{ number_format($expense, 0, ',', '.') }}</p>
    </div>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-4 py-3 font-medium text-gray-600">Tanggal</th>
                <th class="px-4 py-3 font-medium text-gray-600">Tipe</th>
                <th class="px-4 py-3 font-medium text-gray-600">Keterangan</th>
                <th class="px-4 py-3 font-medium text-gray-600 text-right">Nominal</th>
                <th class="px-4 py-3 font-medium text-gray-600">Nota</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($transactions as $t)
            <tr>
                <td class="px-4 py-3">{{ $t->date->format('d/m/Y') }}</td>
                <td class="px-4 py-3">
                    @if ($t->type === 'income')
                        <span class="text-green-600 font-medium">Pemasukan</span>
                    @else
                        <span class="text-red-600 font-medium">Pengeluaran</span>
                    @endif
                </td>
                <td class="px-4 py-3">{{ $t->description }}</td>
                <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                <td class="px-4 py-3">
                    @if ($t->note_image)
                        <a href="{{ asset('storage/' . $t->note_image) }}" target="_blank" class="text-blue-600 hover:underline">Lihat</a>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-400">Tidak ada transaksi di bulan ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection