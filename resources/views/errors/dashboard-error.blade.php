<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Error</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl p-8 max-w-2xl w-full">
            <div class="flex items-center mb-4">
                <svg class="h-12 w-12 text-red-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Dashboard Error</h1>
                    <p class="text-gray-600">Role: {{ $role ?? 'Unknown' }}</p>
                </div>
            </div>

            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <p class="text-sm text-red-700 font-mono">{{ $error }}</p>
            </div>

            <div class="space-y-3">
                <h3 class="font-semibold text-gray-700">Debug Information:</h3>
                <div class="bg-gray-50 p-4 rounded">
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li><strong>User:</strong> {{ Auth::user()->name ?? 'Not authenticated' }}</li>
                        <li><strong>Email:</strong> {{ Auth::user()->email ?? 'N/A' }}</li>
                        <li><strong>Roles:</strong> {{ Auth::user()->getRoleNames()->implode(', ') ?? 'None' }}</li>
                        <li><strong>Request URL:</strong> {{ url()->current() }}</li>
                    </ul>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Logout
                </a>
                <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Retry Dashboard
                </a>
                <a href="/" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Back to Home
                </a>
            </div>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </div>
</body>
</html>
