@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-4">Dashboard</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded shadow p-4">
        <p class="text-sm text-gray-500">Pemasukan Bulan Ini</p>
        <p class="text-2xl font-bold text-green-600">Rp {{ number_format($income, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded shadow p-4">
        <p class="text-sm text-gray-500">Pengeluaran Bulan Ini</p>
        <p class="text-2xl font-bold text-red-600">Rp {{ number_format($expense, 0, ',', '.') }}</p>
    </div>
</div>
<h2 class="text-lg font-semibold text-gray-800 mb-3">Transaksi Terbaru</h2>
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-4 py-3 font-medium text-gray-600">Tanggal</th>
                <th class="px-4 py-3 font-medium text-gray-600">Tipe</th>
                <th class="px-4 py-3 font-medium text-gray-600">Keterangan</th>
                <th class="px-4 py-3 font-medium text-gray-600 text-right">Nominal</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($recent as $t)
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
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    <a href="{{ route('transactions.index') }}" class="text-blue-600 hover:underline text-sm">Lihat semua transaksi →</a>
</div>
@endsection