@extends('layouts.app')
@section('title', 'Semua Transaksi')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold text-gray-800">Semua Transaksi</h1>
    <a href="{{ route('transactions.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">+ Tambah</a>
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
                <th class="px-4 py-3 font-medium text-gray-600"></th>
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
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('transactions.edit', $t) }}" class="text-yellow-600 hover:underline text-xs">Edit</a>
                    <form action="{{ route('transactions.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $transactions->links() }}
</div>
@endsection