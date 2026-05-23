@extends('layouts.app')
@section('title', 'Edit Transaksi')
@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-4">Edit Transaksi</h1>
<div class="bg-white rounded shadow p-6 max-w-lg">
    <form action="{{ route('transactions.update', $transaction) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
            <select name="type" required class="w-full border rounded px-3 py-2 text-sm">
                <option value="income" {{ old('type', $transaction->type) === 'income' ? 'selected' : '' }}>Pemasukan</option>
                <option value="expense" {{ old('type', $transaction->type) === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
            @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
            <input type="number" name="amount" step="0.01" required class="w-full border rounded px-3 py-2 text-sm" value="{{ old('amount', $transaction->amount) }}">
            @error('amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
            <input type="text" name="description" maxlength="255" required class="w-full border rounded px-3 py-2 text-sm" value="{{ old('description', $transaction->description) }}">
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
            <input type="date" name="date" required class="w-full border rounded px-3 py-2 text-sm" value="{{ old('date', $transaction->date->format('Y-m-d')) }}">
            @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Nota (opsional)</label>
            @if ($transaction->note_image)
                <p class="text-xs text-gray-500 mb-1">Nota saat ini: <a href="{{ asset('storage/' . $transaction->note_image) }}" target="_blank" class="text-blue-600 hover:underline">Lihat</a></p>
            @endif
            <input type="file" name="note_image" accept="image/*" class="w-full text-sm">
            @error('note_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Update</button>
            <a href="{{ route('transactions.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-300">Batal</a>
        </div>
    </form>
</div>
@endsection