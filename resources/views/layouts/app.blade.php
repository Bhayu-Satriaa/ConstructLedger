<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cashflow Pribadi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-lg font-semibold text-gray-800">Cashflow Pribadi</a>
            <div class="flex gap-4 text-sm text-gray-600">
                <a href="{{ url('/') }}" class="hover:text-gray-900">Dashboard</a>
                <a href="{{ route('transactions.index') }}" class="hover:text-gray-900">Transaksi</a>
                <a href="{{ url('/monthly') }}" class="hover:text-gray-900">Bulanan</a>
            </div>
        </div>
    </nav>
    <main class="max-w-5xl mx-auto px-4 py-6">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>